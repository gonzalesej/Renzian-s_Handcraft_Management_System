<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // =========================================================
        // FUNCTIONS
        // =========================================================

        // — 1. GetTotalOrdersByCustomer(cust_id)
        // Returns the total number of orders placed by a customer
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalOrdersByCustomer');
        DB::unprepared('
            CREATE FUNCTION GetTotalOrdersByCustomer(cust_id INT)
            RETURNS INT
            READS SQL DATA
            BEGIN
                DECLARE total INT;
                SELECT COUNT(*)
                INTO total
                FROM orders
                WHERE CustomerID = cust_id;
                RETURN total;
            END
        ');

        // — 2. GetTotalRevenueByCustomer(cust_id)
        // Returns the total amount paid by a specific customer
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalRevenueByCustomer');
        DB::unprepared('
            CREATE FUNCTION GetTotalRevenueByCustomer(cust_id INT)
            RETURNS DECIMAL(10,2)
            READS SQL DATA
            BEGIN
                DECLARE total DECIMAL(10,2);
                SELECT COALESCE(SUM(p.AmountPaid), 0)
                INTO total
                FROM payment p
                JOIN orders o ON p.OrderID = o.OrderID
                WHERE o.CustomerID = cust_id;
                RETURN total;
            END
        ');

        // — 3. GetTotalMaterialUsed(material_id)
        // Returns the total quantity used for a specific material
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalMaterialUsed');
        DB::unprepared('
            CREATE FUNCTION GetTotalMaterialUsed(material_id INT)
            RETURNS DECIMAL(10,2)
            READS SQL DATA
            BEGIN
                DECLARE total DECIMAL(10,2);
                SELECT COALESCE(SUM(QuantityUsed), 0)
                INTO total
                FROM material_usage
                WHERE MaterialID = material_id;
                RETURN total;
            END
        ');

        // — 4. GetProductTotalCost(product_id)
        // Returns the estimated cost of a product based on its materials
        DB::unprepared('DROP FUNCTION IF EXISTS GetProductTotalCost');
        DB::unprepared('
            CREATE FUNCTION GetProductTotalCost(product_id INT)
            RETURNS DECIMAL(10,2)
            READS SQL DATA
            BEGIN
                DECLARE total DECIMAL(10,2);
                SELECT COALESCE(SUM(pm.QuantityUsed * m.StockQuantity), 0)
                INTO total
                FROM productmaterial pm
                JOIN material m ON pm.MaterialID = m.MaterialID
                WHERE pm.ProductID = product_id;
                RETURN total;
            END
        ');

        // =========================================================
        // VIEWS
        // =========================================================

        // — 1. vw_order_summary
        // Orders with customer name, total amount, and payment status
        DB::unprepared('DROP VIEW IF EXISTS vw_order_summary');
        DB::unprepared('
            CREATE VIEW vw_order_summary AS
            SELECT
                o.OrderID,
                c.Name AS CustomerName,
                c.ContactNumber,
                o.OrderDate,
                o.Status AS OrderStatus,
                o.FulfillmentMethod,
                o.TotalAmount,
                COALESCE(p.AmountPaid, 0) AS AmountPaid,
                COALESCE(p.AmountDue, 0) AS AmountDue,
                p.PaymentMethod
            FROM orders o
            LEFT JOIN customer c ON o.CustomerID = c.UserID
            LEFT JOIN payment p ON o.OrderID = p.OrderID
        ');

        // — 2. vw_product_materials
        // Products with their required materials and quantities
        DB::unprepared('DROP VIEW IF EXISTS vw_product_materials');
        DB::unprepared('
            CREATE VIEW vw_product_materials AS
            SELECT
                p.ProductID,
                p.ProductName,
                p.ProductType,
                p.Price,
                m.MaterialID,
                m.MaterialName,
                m.Color,
                pm.QuantityUsed,
                pm.Unit,
                m.StockQuantity AS CurrentStock
            FROM product p
            JOIN productmaterial pm ON p.ProductID = pm.ProductID
            JOIN material m ON pm.MaterialID = m.MaterialID
        ');

        // — 3. vw_delivery_status
        // Orders with their delivery information
        DB::unprepared('DROP VIEW IF EXISTS vw_delivery_status');
        DB::unprepared('
            CREATE VIEW vw_delivery_status AS
            SELECT
                o.OrderID,
                c.Name AS CustomerName,
                c.Address AS CustomerAddress,
                o.Status AS OrderStatus,
                o.FulfillmentMethod,
                d.DeliveryID,
                d.DeliveryType,
                d.DeliveryFee,
                d.DeliveryStatus,
                d.Address AS DeliveryAddress,
                d.DeliveryDate
            FROM orders o
            LEFT JOIN customer c ON o.CustomerID = c.UserID
            LEFT JOIN delivery d ON o.OrderID = d.OrderID
        ');

        // — 4. vw_material_stock
        // Remaining material stock after all recorded usage
        DB::unprepared('DROP VIEW IF EXISTS vw_material_stock');
        DB::unprepared('
            CREATE VIEW vw_material_stock AS
            SELECT
                m.MaterialID,
                m.MaterialName,
                m.Color,
                m.StockQuantity AS OriginalStock,
                COALESCE(SUM(mu.QuantityUsed), 0) AS TotalUsed,
                (m.StockQuantity - COALESCE(SUM(mu.QuantityUsed), 0)) AS RemainingStock,
                m.ReorderLevel,
                CASE
                    WHEN (m.StockQuantity - COALESCE(SUM(mu.QuantityUsed), 0)) <= m.ReorderLevel
                    THEN "Low Stock"
                    ELSE "Sufficient"
                END AS StockStatus
            FROM material m
            LEFT JOIN material_usage mu ON m.MaterialID = mu.MaterialID
            GROUP BY
                m.MaterialID,
                m.MaterialName,
                m.Color,
                m.StockQuantity,
                m.ReorderLevel
        ');

        // =========================================================
        // STORED PROCEDURES
        // =========================================================

        // — 1. PlaceOrder(cust_id, product_id, qty, design_notes, preferred_color, fulfillment_method)
        // Creates an order and its order detail in one call
        DB::unprepared('DROP PROCEDURE IF EXISTS PlaceOrder');
        DB::unprepared('
            CREATE PROCEDURE PlaceOrder(
                IN cust_id INT,
                IN product_id INT,
                IN qty INT,
                IN design_notes TEXT,
                IN preferred_color VARCHAR(100),
                IN fulfillment_method VARCHAR(50)
            )
            BEGIN
                DECLARE unit_price DECIMAL(10,2);
                DECLARE subtotal DECIMAL(10,2);
                DECLARE new_order_id INT;

                SELECT Price INTO unit_price
                FROM product
                WHERE ProductID = product_id;

                SET subtotal = unit_price * qty;

                INSERT INTO orders (CustomerID, OrderDate, Status, FulfillmentMethod, TotalAmount, UpdatedAt)
                VALUES (cust_id, NOW(), "Pending", fulfillment_method, subtotal, NOW());

                SET new_order_id = LAST_INSERT_ID();

                INSERT INTO orderdetails (OrderID, ProductID, UnitPrice, Quantity, Subtotal, DesignNotes, PreferredColor)
                VALUES (new_order_id, product_id, unit_price, qty, subtotal, design_notes, preferred_color);

                SELECT new_order_id AS OrderID, subtotal AS TotalAmount;
            END
        ');

        // — 2. ProcessPayment(order_id, amount_paid, payment_method)
        // Records a payment and updates order status
        DB::unprepared('DROP PROCEDURE IF EXISTS ProcessPayment');
        DB::unprepared('
            CREATE PROCEDURE ProcessPayment(
                IN order_id INT,
                IN amount_paid DECIMAL(10,2),
                IN payment_method VARCHAR(50)
            )
            BEGIN
                DECLARE total DECIMAL(10,2);
                DECLARE amount_due DECIMAL(10,2);

                SELECT TotalAmount INTO total
                FROM orders
                WHERE OrderID = order_id;

                SET amount_due = total - amount_paid;

                INSERT INTO payment (OrderID, PaymentDate, PaymentMethod, Amount, AmountDue, AmountPaid, AmountTendered)
                VALUES (order_id, NOW(), payment_method, total, amount_due, amount_paid, amount_paid);

                IF amount_due <= 0 THEN
                    UPDATE orders SET Status = "Confirmed", ConfirmedDate = NOW() WHERE OrderID = order_id;
                END IF;

                SELECT order_id AS OrderID, total AS TotalAmount, amount_paid AS AmountPaid, amount_due AS AmountDue;
            END
        ');

        // — 3. UpdateMaterialUsage(product_id, qty_produced, work_order_id)
        // Deducts materials from stock when a product is produced
        DB::unprepared('DROP PROCEDURE IF EXISTS UpdateMaterialUsage');
        DB::unprepared('
            CREATE PROCEDURE UpdateMaterialUsage(
                IN product_id INT,
                IN qty_produced INT,
                IN work_order_id INT
            )
            BEGIN
                DECLARE done INT DEFAULT 0;
                DECLARE mat_id INT;
                DECLARE qty_used DECIMAL(10,2);

                DECLARE mat_cursor CURSOR FOR
                    SELECT MaterialID, QuantityUsed
                    FROM productmaterial
                    WHERE ProductID = product_id;

                DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

                OPEN mat_cursor;
                read_loop: LOOP
                    FETCH mat_cursor INTO mat_id, qty_used;
                    IF done THEN
                        LEAVE read_loop;
                    END IF;

                    INSERT INTO material_usage (WorkOrderID, MaterialID, QuantityUsed, DateUsed)
                    VALUES (work_order_id, mat_id, qty_used * qty_produced, NOW());
                END LOOP;
                CLOSE mat_cursor;

                SELECT "Material usage updated successfully." AS Message;
            END
        ');

        // — 4. GetOrderDetails(order_id)
        // Returns full order info: customer, items, delivery, payment
        DB::unprepared('DROP PROCEDURE IF EXISTS GetOrderDetails');
        DB::unprepared('
            CREATE PROCEDURE GetOrderDetails(IN order_id INT)
            BEGIN
                -- Order + Customer info
                SELECT
                    o.OrderID,
                    c.Name AS CustomerName,
                    c.ContactNumber,
                    c.MessengerAccount,
                    o.OrderDate,
                    o.Status,
                    o.FulfillmentMethod,
                    o.TotalAmount,
                    o.ConfirmedDate,
                    o.ReadyForDeliveryDate
                FROM orders o
                LEFT JOIN customer c ON o.CustomerID = c.UserID
                WHERE o.OrderID = order_id;

                -- Order items
                SELECT
                    od.OrderDetailID,
                    p.ProductName,
                    p.ProductType,
                    od.UnitPrice,
                    od.Quantity,
                    od.Subtotal,
                    od.DesignNotes,
                    od.PreferredColor
                FROM orderdetails od
                LEFT JOIN product p ON od.ProductID = p.ProductID
                WHERE od.OrderID = order_id;

                -- Delivery info
                SELECT
                    d.DeliveryID,
                    d.DeliveryType,
                    d.DeliveryFee,
                    d.DeliveryStatus,
                    d.Address,
                    d.DeliveryDate
                FROM delivery d
                WHERE d.OrderID = order_id;

                -- Payment info
                SELECT
                    p.PaymentID,
                    p.PaymentDate,
                    p.PaymentMethod,
                    p.Amount,
                    p.AmountPaid,
                    p.AmountDue,
                    p.AmountTendered
                FROM payment p
                WHERE p.OrderID = order_id;
            END
        ');
    }

    public function down(): void
    {
        // Drop Procedures
        DB::unprepared('DROP PROCEDURE IF EXISTS GetOrderDetails');
        DB::unprepared('DROP PROCEDURE IF EXISTS UpdateMaterialUsage');
        DB::unprepared('DROP PROCEDURE IF EXISTS ProcessPayment');
        DB::unprepared('DROP PROCEDURE IF EXISTS PlaceOrder');

        // Drop Views
        DB::unprepared('DROP VIEW IF EXISTS vw_material_stock');
        DB::unprepared('DROP VIEW IF EXISTS vw_delivery_status');
        DB::unprepared('DROP VIEW IF EXISTS vw_product_materials');
        DB::unprepared('DROP VIEW IF EXISTS vw_order_summary');

        // Drop Functions
        DB::unprepared('DROP FUNCTION IF EXISTS GetProductTotalCost');
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalMaterialUsed');
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalRevenueByCustomer');
        DB::unprepared('DROP FUNCTION IF EXISTS GetTotalOrdersByCustomer');
    }
};

-- 1. Customers
CREATE TABLE Customers (
    CustomerID VARCHAR(10) PRIMARY KEY,
    CustomerName VARCHAR(100) NOT NULL,
    CustomerCity VARCHAR(50) NOT NULL
);




-- 2. Customer Phones
CREATE TABLE CustomerPhones (
    CustomerID VARCHAR(10),
    PhoneNumber VARCHAR(15),


    PRIMARY KEY (CustomerID, PhoneNumber),


    FOREIGN KEY (CustomerID)
        REFERENCES Customers(CustomerID)
);




-- 3. Products
CREATE TABLE Products (
    ProductID VARCHAR(10) PRIMARY KEY,
    ProductName VARCHAR(100) NOT NULL,
    Price DECIMAL(10,2) NOT NULL
);




-- 4. Orders
CREATE TABLE Orders (
    OrderID INT PRIMARY KEY,
    CustomerID VARCHAR(10) NOT NULL,
    ProductID VARCHAR(10) NOT NULL,


    FOREIGN KEY (CustomerID)
        REFERENCES Customers(CustomerID),


    FOREIGN KEY (ProductID)
        REFERENCES Products(ProductID)
);

-- Customers
INSERT INTO Customers
(CustomerID, CustomerName, CustomerCity)
VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');




-- Customer Phones
INSERT INTO CustomerPhones
(CustomerID, PhoneNumber)
VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002');




-- Products
INSERT INTO Products
(ProductID, ProductName, Price)
VALUES
('P01', 'Wireless Mouse', 850),
('P02', 'USB-C Cable', 350);




-- Orders
INSERT INTO Orders
(OrderID, CustomerID, ProductID)
VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

Sarayu Gautam, 10 min
SELECT
    CustomerName,
    ProductName,
    OrderID,
    PhoneNumber
FROM
    Customers c 
JOIN 
	Orders o ON o.CustomerID = c.CustomerID
JOIN
	Products p ON o.ProductID = p.ProductID


JOIN 
	CustomerPhones cp ON cp.CustomerID = c.CustomerID;

Sarayu Gautam, 1 min
CREATE VIEW vw_CustomerOrders AS


SELECT
    CustomerName,
    ProductName,
    OrderID,
    PhoneNumber
FROM
    Customers c 
JOIN 
	Orders o ON o.CustomerID = c.CustomerID
JOIN
	Products p ON o.ProductID = p.ProductID


JOIN 
	CustomerPhones cp ON cp.CustomerID = c.CustomerID;
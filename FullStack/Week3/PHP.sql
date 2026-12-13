/*Highest Ordering Customer*/

SELECT
CustomerName,
COUNT(o.CustomerID) AS orderNum
FROM
Customers c
JOIN Orders o ON o.CustomerID = c.CustomerID
GROUP BY CustomerName
HAVING COUNT(o.CustomerID) > 0
ORDER BY CustomerName DESC
LIMIT 1
;


WITH CTE AS(
    SELECT CustomerName, COUNT(o.CustomerID) AS orderNum FROM  Orders o
    JOIN Customers c ON o.CustomerID = c.CustomerID
GROUP BY o.CustomerID)


SELECT
CustomerName
FROM
CTE
HAVING orderNum = MAX(orderNum) ;
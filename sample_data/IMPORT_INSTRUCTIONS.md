# Sample Data Import Instructions for Microsoft Access

## Quick Start

This folder contains sample CSV files that you can import into your Access template to test the migration tool.

## Files Included

1. **customers.csv** - 15 sample customers with contact information
2. **products.csv** - 20 sample products across different categories
3. **orders.csv** - 20 sample orders with various statuses
4. **order_details.csv** - Order line items linking orders to products
5. **employees.csv** - 15 sample employees with organizational hierarchy

## How to Import into Microsoft Access

### Method 1: Using Access Import Wizard (Recommended)

1. **Open your Access database** (tf01225343.accdb)

2. **Go to External Data tab** → Get External Data section

3. **Click "New Data Source"** → From File → Text File

4. **Select the CSV file** (e.g., customers.csv)

5. **Import Wizard will open:**
   - Choose "Import the source data into a new table"
   - Click OK

6. **Configure import settings:**
   - ✓ Check "First Row Contains Field Names"
   - Click "Next"

7. **Set field options:**
   - Review data types (Access usually detects them correctly)
   - Set primary key if needed
   - Click "Next"

8. **Name the table:**
   - Use the CSV filename without extension (e.g., "customers")
   - Click "Finish"

9. **Repeat for all CSV files** in this order:
   - customers.csv
   - products.csv
   - employees.csv
   - orders.csv
   - order_details.csv

### Method 2: Quick Import (All Files)

1. Open Access database
2. For each CSV file:
   - External Data → Text File
   - Select file → Import
   - First row contains headers: YES
   - Let Access detect data types
   - Name table same as file (without .csv)

### Method 3: Using VBA Script

Open VBA Editor (Alt+F11) and run this script:

```vba
Sub ImportAllCSVFiles()
    Dim csvPath As String
    csvPath = "C:\githublocal\msaccessmigrationdemo\sample_data\"
    
    ' Import each CSV file
    DoCmd.TransferText acImportDelim, , "customers", csvPath & "customers.csv", True
    DoCmd.TransferText acImportDelim, , "products", csvPath & "products.csv", True
    DoCmd.TransferText acImportDelim, , "employees", csvPath & "employees.csv", True
    DoCmd.TransferText acImportDelim, , "orders", csvPath & "orders.csv", True
    DoCmd.TransferText acImportDelim, , "order_details", csvPath & "order_details.csv", True
    
    MsgBox "All CSV files imported successfully!", vbInformation
End Sub
```

## Data Relationships

The sample data includes the following relationships:

```
customers (1) ─────< orders (many)
products (1) ──────< order_details (many)
orders (1) ────────< order_details (many)
employees (1) ─────< employees (many) [self-referencing via ManagerID]
```

## After Import: Create Relationships

1. **Database Tools tab** → Relationships

2. **Add tables** to the relationship window

3. **Create relationships:**
   - Drag `CustomerID` from customers to orders
   - Drag `ProductID` from products to order_details
   - Drag `OrderID` from orders to order_details
   - Drag `EmployeeID` from employees to `ManagerID` in employees

4. **Enforce referential integrity** (optional but recommended)

5. **Save relationships**

## Verify Import

After importing, verify your data:

```sql
-- Check record counts
SELECT COUNT(*) FROM customers;     -- Should be 15
SELECT COUNT(*) FROM products;      -- Should be 20
SELECT COUNT(*) FROM orders;        -- Should be 20
SELECT COUNT(*) FROM order_details; -- Should be 27
SELECT COUNT(*) FROM employees;     -- Should be 15
```

## Testing the Migration

Once imported:

1. **Save as .accdb** if you opened the template
2. **Run the extraction script:**
   ```bash
   python extract_access_data.py tf01225343.accdb
   ```

3. **Check the output:**
   - extracted_data/schema.sql
   - extracted_data/customers.csv
   - extracted_data/products.csv
   - etc.

4. **Import to MySQL and test the web app**

## Sample Queries to Test

Try these queries in Access to verify the data:

```sql
-- Customers with their order counts
SELECT c.FirstName, c.LastName, COUNT(o.OrderID) AS OrderCount
FROM customers c LEFT JOIN orders o ON c.CustomerID = o.CustomerID
GROUP BY c.FirstName, c.LastName;

-- Products sold and quantities
SELECT p.ProductName, SUM(od.Quantity) AS TotalSold
FROM products p INNER JOIN order_details od ON p.ProductID = od.ProductID
GROUP BY p.ProductName
ORDER BY TotalSold DESC;

-- Employee hierarchy
SELECT e.FirstName, e.LastName, e.Position, 
       m.FirstName AS ManagerFirstName, m.LastName AS ManagerLastName
FROM employees e LEFT JOIN employees m ON e.ManagerID = m.EmployeeID;
```

## Troubleshooting

**Import fails:**
- Ensure CSV files are not open in Excel
- Check for special characters in data
- Verify file encoding is UTF-8

**Data types wrong:**
- Manually adjust field types after import
- Use Import Specification to save settings

**Primary keys not set:**
- After import, go to Design View
- Set appropriate field as Primary Key

## Need Help?

Refer to the main README.md for complete migration instructions.

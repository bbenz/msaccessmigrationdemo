"""
Microsoft Access Database Extractor
Extracts schema and data from Access database to MySQL-compatible format
"""

import pyodbc
import csv
import json
import os
from pathlib import Path

class AccessExtractor:
    def __init__(self, accdb_path):
        self.accdb_path = accdb_path
        self.connection = None
        self.output_dir = Path("extracted_data")
        self.output_dir.mkdir(exist_ok=True)
        
    def connect(self):
        """Connect to Access database"""
        try:
            # Connection string for Access
            conn_str = (
                r'Driver={Microsoft Access Driver (*.mdb, *.accdb)};'
                f'DBQ={self.accdb_path};'
            )
            self.connection = pyodbc.connect(conn_str)
            print(f"✓ Connected to {self.accdb_path}")
            return True
        except Exception as e:
            print(f"✗ Connection failed: {e}")
            print("\nTroubleshooting:")
            print("1. Make sure the .accdt file is opened in Access and saved as .accdb")
            print("2. Install Access Database Engine: https://www.microsoft.com/en-us/download/details.aspx?id=54920")
            return False
    
    def get_tables(self):
        """Get list of user tables (exclude system tables)"""
        cursor = self.connection.cursor()
        tables = []
        for table_info in cursor.tables(tableType='TABLE'):
            table_name = table_info.table_name
            # Skip system tables
            if not table_name.startswith('MSys') and not table_name.startswith('~'):
                tables.append(table_name)
        print(f"\n✓ Found {len(tables)} tables: {', '.join(tables)}")
        return tables
    
    def get_table_schema(self, table_name):
        """Extract table schema information"""
        cursor = self.connection.cursor()
        columns = []
        
        for column in cursor.columns(table=table_name):
            col_info = {
                'name': column.column_name,
                'type': column.type_name,
                'size': column.column_size,
                'nullable': column.nullable,
                'default': column.column_def
            }
            columns.append(col_info)
        
        return columns
    
    def access_to_mysql_type(self, access_type, size):
        """Convert Access data types to MySQL types"""
        type_map = {
            'VARCHAR': f'VARCHAR({size})',
            'CHAR': f'CHAR({size})',
            'INTEGER': 'INT',
            'SMALLINT': 'SMALLINT',
            'REAL': 'FLOAT',
            'DOUBLE': 'DOUBLE',
            'CURRENCY': 'DECIMAL(19,4)',
            'DATETIME': 'DATETIME',
            'BIT': 'BOOLEAN',
            'LONGCHAR': 'TEXT',
            'COUNTER': 'INT AUTO_INCREMENT',
            'BYTE': 'TINYINT',
        }
        
        access_type_upper = access_type.upper()
        for key in type_map:
            if key in access_type_upper:
                return type_map[key]
        
        return 'VARCHAR(255)'  # Default fallback
    
    def generate_mysql_schema(self, table_name, columns):
        """Generate MySQL CREATE TABLE statement"""
        sql = f"CREATE TABLE `{table_name}` (\n"
        col_defs = []
        
        for col in columns:
            mysql_type = self.access_to_mysql_type(col['type'], col['size'])
            nullable = "" if col['nullable'] else "NOT NULL"
            col_def = f"  `{col['name']}` {mysql_type} {nullable}"
            col_defs.append(col_def.strip())
        
        sql += ",\n".join(col_defs)
        sql += "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
        
        return sql
    
    def export_table_data(self, table_name):
        """Export table data to CSV"""
        cursor = self.connection.cursor()
        
        try:
            cursor.execute(f"SELECT * FROM [{table_name}]")
            rows = cursor.fetchall()
            
            if not rows:
                print(f"  ⚠ Table '{table_name}' is empty")
                return 0
            
            # Get column names
            columns = [column[0] for column in cursor.description]
            
            # Write to CSV
            csv_path = self.output_dir / f"{table_name}.csv"
            with open(csv_path, 'w', newline='', encoding='utf-8') as csvfile:
                writer = csv.writer(csvfile)
                writer.writerow(columns)
                
                for row in rows:
                    # Convert row to list and handle None values
                    row_data = [str(val) if val is not None else '' for val in row]
                    writer.writerow(row_data)
            
            print(f"  ✓ Exported {len(rows)} rows to {csv_path.name}")
            return len(rows)
            
        except Exception as e:
            print(f"  ✗ Error exporting {table_name}: {e}")
            return 0
    
    def generate_mysql_import_script(self, table_name):
        """Generate MySQL LOAD DATA statement"""
        csv_file = f"{table_name}.csv"
        sql = f"""
-- Import data for {table_name}
LOAD DATA LOCAL INFILE '{csv_file}'
INTO TABLE `{table_name}`
FIELDS TERMINATED BY ','
ENCLOSED BY '"'
LINES TERMINATED BY '\\n'
IGNORE 1 ROWS;
"""
        return sql
    
    def extract_all(self):
        """Main extraction process"""
        if not self.connect():
            return False
        
        print("\n" + "="*60)
        print("EXTRACTING ACCESS DATABASE")
        print("="*60)
        
        tables = self.get_tables()
        
        # Storage for all schemas
        all_schemas = []
        all_imports = []
        metadata = {
            'database_name': Path(self.accdb_path).stem,
            'tables': []
        }
        
        for table_name in tables:
            print(f"\n📋 Processing table: {table_name}")
            
            # Get schema
            columns = self.get_table_schema(table_name)
            schema_sql = self.generate_mysql_schema(table_name, columns)
            all_schemas.append(f"-- Table: {table_name}\n{schema_sql}\n")
            
            # Export data
            row_count = self.export_table_data(table_name)
            
            # Generate import script
            import_sql = self.generate_mysql_import_script(table_name)
            all_imports.append(import_sql)
            
            # Store metadata
            metadata['tables'].append({
                'name': table_name,
                'row_count': row_count,
                'columns': [{'name': c['name'], 'type': c['type']} for c in columns]
            })
        
        # Write schema file
        schema_file = self.output_dir / "schema.sql"
        with open(schema_file, 'w', encoding='utf-8') as f:
            f.write("-- MySQL Schema Generated from Access Database\n")
            f.write(f"-- Source: {self.accdb_path}\n\n")
            f.write(f"CREATE DATABASE IF NOT EXISTS {metadata['database_name']};\n")
            f.write(f"USE {metadata['database_name']};\n\n")
            f.write("\n".join(all_schemas))
        
        print(f"\n✓ Schema written to {schema_file}")
        
        # Write import script
        import_file = self.output_dir / "import_data.sql"
        with open(import_file, 'w', encoding='utf-8') as f:
            f.write("-- MySQL Data Import Script\n")
            f.write(f"USE {metadata['database_name']};\n\n")
            f.write("\n".join(all_imports))
        
        print(f"✓ Import script written to {import_file}")
        
        # Write metadata
        metadata_file = self.output_dir / "metadata.json"
        with open(metadata_file, 'w', encoding='utf-8') as f:
            json.dump(metadata, f, indent=2)
        
        print(f"✓ Metadata written to {metadata_file}")
        
        print("\n" + "="*60)
        print("✓ EXTRACTION COMPLETE!")
        print("="*60)
        print(f"\nOutput directory: {self.output_dir.absolute()}")
        print(f"Tables extracted: {len(tables)}")
        print("\nNext steps:")
        print("1. Review schema.sql and adjust data types if needed")
        print("2. Import schema: mysql -u root -p < extracted_data/schema.sql")
        print("3. Import data: mysql -u root -p < extracted_data/import_data.sql")
        
        return True
    
    def close(self):
        """Close database connection"""
        if self.connection:
            self.connection.close()

if __name__ == "__main__":
    import sys
    
    print("="*60)
    print("Microsoft Access to MySQL Extractor")
    print("="*60)
    
    # First, user needs to open .accdt in Access and save as .accdb
    print("\n⚠ IMPORTANT: Before running this script:")
    print("1. Open tf01225343.accdt in Microsoft Access")
    print("2. Save it as a regular database (.accdb)")
    print("3. Close Access")
    print("4. Run this script with the .accdb file path\n")
    
    if len(sys.argv) > 1:
        accdb_path = sys.argv[1]
    else:
        # Default to looking for .accdb file
        accdb_path = input("Enter path to .accdb file: ").strip('"')
    
    if not os.path.exists(accdb_path):
        print(f"✗ File not found: {accdb_path}")
        sys.exit(1)
    
    extractor = AccessExtractor(accdb_path)
    
    try:
        extractor.extract_all()
    finally:
        extractor.close()

# YouShop

YouShop is a simple e-commerce project built with PHP, MySQL, HTML and Tailwind CSS.

## Technologies

- HTML
- Tailwind CSS
- PHP
- MySQL
- PDO

## Project Structure

```text
YouShop/
│
├── databases-sql/
│   ├── create-tables/
│   │   ├── create-category.sql
│   │   ├── create-product.sql
│   │   └── create-tag.sql
│   │
│   ├── insert_data/
│   │   └── insert_data.sql
│   │
│   └── create-databases.sql
│
├── MCD-MLD/
│   ├── youshop-mcd.png
│   └── mld-youshop.png
│
├── index.php
└── README.md
```

## Database

Database name: `YOUSHOP`

The database contains the following tables:

- Category
- Product
- Tag
- category_tag

## How to Run

1. Start MySQL.
2. Create the `YOUSHOP` database.
3. Execute the SQL files to create the tables and insert data.
4. Configure the PDO connection in `index.php`.
5. Open the project terminal.
6. Start the PHP server:

```bash
php -S localhost:8000
```

7. Open your browser:

```text
http://localhost:8000
```

## Current Features

- Connect to MySQL using PDO.
- Display products from the database.
- Display product categories.
- Display product names, descriptions and prices.

## Author

YouShop - Web Development Project
# Product API

Simple REST API using PHP and MySQL.

## Setup

1. Copy the project to `htdocs`
2. Create database `products_db`
3. Run this SQL:

```sql
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL
);
```

4. Start Apache and MySQL in XAMPP

## Endpoints

- GET `/api/products` - get all products  
- POST `/api/products` - add product  
- PUT `/api/products/{id}` - update product  
- DELETE `/api/products/{id}` - delete product  

## Testing

Open in browser:  
http://localhost/product-api/test.php

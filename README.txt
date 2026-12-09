SWEET HEAVEN BAKERY - PHP + MYSQL PROJECT

FLOW:
index.php -> register.php -> menu.php -> cart.php -> bill.php

DATABASE:
Database name: bakery_db

TABLES:
1. customers
2. products
3. orders
4. order_items

CART + WISHLIST:
Cart and wishlist are kept in PHP SESSION for this basic project.

SETUP:
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Create/import database.sql.
4. Copy bakery_project folder to:
   C:\xampp\htdocs\
5. Open:
   http://localhost/bakery_project/

CUSTOMER TABLE COLUMNS:
customer_id, customer_name, address, mobile, email, birthday

PRODUCT TABLE COLUMNS:
product_id, product_name, category, price, image

ORDERS TABLE COLUMNS:
order_id, customer_id, subtotal, discount, grand_total, order_date

ORDER_ITEMS COLUMNS:
item_id, order_id, product_name, price, qty, total

DISCOUNT:
If subtotal is 1000 or more, 10% discount is applied.
You can change this in bill.php.

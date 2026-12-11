#  NewsWatch – News Management System

##  About the Project

**NewsWatch** is a web-based News Management System developed using PHP and MySQL. It allows users to view the latest news articles, browse news categories, and search for specific news. It also provides an administration section to manage news articles.

This project is developed as part of an academic web development project.

##  Features

-  Home page displaying the latest news articles.
-  View individual news articles.
-  Browse news by category.
-  Search for news articles.
-  User registration and login pages.
-  Admin section.
-  Add new news articles.
-  Edit existing articles.
-  Delete articles.
-  MySQL database integration.

##  Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Web page structure |
| CSS | Styling |
| PHP | Backend development |
| MySQL | Database management |
| Bootstrap | Responsive design (where included) |
| XAMPP | Local development server |

## Project Structure

```text
NewsWatch/
│
├── index.php
├── article.php
├── category.php
├── search.php
├── login.php
├── signup.php
├── logout.php
├── admin.php
├── admin_articles.php
├── add_article.php
├── edit_article.php
├── delete.php
├── db.php
├── test_db.php
└── newswatch.sql
```

##  Installation and Setup

### Step 1: Install XAMPP

Download and install XAMPP.

### Step 2: Copy the Project

Copy the NewsWatch project folder into:

```text
C:\xampp\htdocs\
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open phpMyAdmin.
2. Create a database named `newswatch`.
3. Select the database.
4. Click the Import tab.
5. Import the `newswatch.sql` file.

### Step 5: Configure Database Connection

Open `db.php` and configure the database connection:

```php
<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "newswatch"
);

if (!$conn) {
    die("Database Connection Failed");
}
?>
```

### Step 6: Run the Project

Open your browser and visit:

```text
http://localhost/NewsWatch/
```

##  Database Tables

The project uses two main database tables:

**1. articles**
- id
- title
- category
- image
- content
- created_at

**2. users**
- id
- username
- password
- email
- role

##  Project Objective

The main objective of NewsWatch is to develop a simple and user-friendly news management website using PHP and MySQL. It demonstrates database connectivity, dynamic content display, user management, and basic CRUD operations.

## Developed By

**Project Name:** NewsWatch  
**Project Type:** Web Development  
**Backend:** PHP  
**Database:** MySQL  
**Local Server:** XAMPP

---

Thank you for visiting the NewsWatch project!

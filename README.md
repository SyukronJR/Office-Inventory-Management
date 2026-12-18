<div align="center">

# Office-Inventory-Management

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![Responsive](https://img.shields.io/badge/Responsive-UI-2EA44F?style=flat-square)

</div>

An office inventory and stock management web system built with **PHP**, **MySQL**, and **Bootstrap** to manage items, categories, incoming and outgoing stock transactions, and inventory reporting.

## Key Features

- **Session-Based Authentication & Role Access (`admin` & `user`)**: Separate views and workflows for administrators and standard users.
- **Category & Item Management (`stock` & `tbkategori`)**: Create, update, delete, search, and monitor item quantities and conditions, including image uploads stored in `uploads/`.
- **Stock In & Stock Out Transactions (`masuk` & `keluar`)**: Record incoming and outgoing stock movements with automatic quantity updates and stock availability validation.
- **Reporting & Date Filtering**: Filter, view, and print reports for incoming items, outgoing items, and stock records across date ranges.

## Tech Stack

- **Backend & Database**: PHP, MySQLi & PDO, MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, FontAwesome
- **Local Development Environment**: Laragon (`C:\laragon\www\sibarang`)

## Folder Structure

```text
office-inventory-management/
├── actions/      # Authentication handlers, session checks, and AJAX/data endpoints
├── assets/       # Static assets (CSS, JS, images, and chart/demo files)
├── config/       # Database connections (MySQLi & PDO) and core application functions
├── database/     # SQL schema and seed dump (manajemen_stok_kantor.sql)
├── pages/        # Application pages (admin and user views)
├── uploads/      # Directory for uploaded item images
├── index.php     # Main application entry point
├── Procfile      # Deployment process configuration
└── README.md     # Project documentation
```

## Local Setup (Laragon)

1. **Clone the repository** into your Laragon web directory:
   ```bash
   git clone [https://github.com/SyukronJR/manajemen-inventaris-kantor.git](https://github.com/SyukronJR/manajemen-inventaris-kantor.git)
   ```
2. **Start MySQL and the web server** in Laragon.
3. **Create and import the `inventaris_kantor` database** using the SQL file in `database/`:
   ```bash
   mysql -h 127.0.0.1 -P 3306 -u root -e "CREATE DATABASE IF NOT EXISTS inventaris_kantor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -h 127.0.0.1 -P 3306 -u root inventaris_kantor < "database/manajemen_stok_kantor.sql"
   ```
4. **Update database credentials** in `config/function.php` if your local host, user, password, or database name (`inventaris_kantor`) differs.
5. **Open the application** in your browser via your Laragon local URL.

## Author

Developed by **Muhammad Syukron** ([GitHub: SyukronJR](https://github.com/SyukronJR)).

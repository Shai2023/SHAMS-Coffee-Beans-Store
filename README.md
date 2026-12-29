# SHAMS Coffee Beans Store

A university team project: an online store for specialty coffee beans, with functionality for managing products, customers, orders, payments, and shipments.

## Project Overview

SHAMS was developed as a database-driven web application. The project combines a PHP-based web interface with a relational MySQL database to support the store's core operations.

## My Contribution

**Role: Database Designer & SQL Developer**  
Worked as part of a three-member team. My individual contribution focused on the database design and SQL implementation:

- Designed the Entity-Relationship Diagram (ERD).
- Designed the relational database schema and defined table relationships.
- Implemented six database tables with primary-key and foreign-key constraints.
- Applied normalization up to Third Normal Form (3NF).
- Wrote 16 SQL queries for the project's data operations.
- Created the `OrderTotals` database view.
- Worked with transactions, including `ROLLBACK`, and database integrity checks.

The PHP application was implemented by the other team members.

## Technology Stack

- PHP 8
- MySQL 8
- PDO
- HTML, CSS, JavaScript
- XAMPP

## Database Highlights

- Relational schema with primary and foreign keys
- Normalized database structure (up to 3NF)
- SQL queries and the `OrderTotals` view
- Transaction handling and integrity validation

## Team

Developed as a three-member university team project.

---

This repository documents the project scope and my database-design contribution.

## Repository Structure

- `app/` — selected PHP application modules, shared layout, stylesheet, and a safe database-configuration template.
- The original project package also references SQL setup scripts (`shamsstore_fixed.sql` and `SHAMS_Group8_SQL_Queries_v6.sql`); these were not included in the ZIP supplied for this update and still need to be added.

## Run Locally

The complete application requires the database schema and sample-data SQL scripts. Configure a local database connection in `app/db.php` and run the application with XAMPP. Never publish real database credentials.

# Customer Support Ticket System

A web-based customer support ticket management system built using PHP, MySQL, and Python Flask.

## Features
- Create, view, update, and delete support tickets
- RESTful APIs for ticket management
- MySQL database integration
- API testing using Postman

## Tech Stack
- PHP
- MySQL
- Python (Flask)
- Postman

## Project Structure
- php-app/ : PHP CRUD web application
- flask-api/ : Flask REST API
- database/ : SQL database dump

## How to Run

### PHP App
1. Install XAMPP
2. Start Apache & MySQL
3. Place project inside htdocs
4. Open browser:
   http://localhost/customer-support-system/php-app/index.php

### Flask API
1. Install dependencies:
   pip install flask mysql-connector-python
2. Run API:
   python app.py
3. Access API:
   http://127.0.0.1:5000/api/tickets

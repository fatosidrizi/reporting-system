# Agency Reporting System

## Overview
The Agency Reporting System is a web-based application designed to facilitate reporting and management within an agency. It features a hierarchical structure that includes roles such as General Director, Department Directors, Team Leaders, and Team Members. The system allows users to authenticate, manage reports, and handle user roles efficiently.

## Features
- **User Authentication**: Secure login and logout functionalities.
- **Role Management**: Different access levels for General Directors, Department Directors, Team Leaders, and Team Members.
- **Report Management**: Users can submit, approve, and retrieve reports.
- **User Management**: Admins can create, update, and delete users and manage their roles.
- **Dashboard**: A user-friendly dashboard displaying key statistics and pending reports.

## Project Structure
```
agency-reporting-system
├── public
│   ├── index.php
│   ├── login.php
│   └── assets
│       ├── css
│       └── js
├── src
│   ├── config
│   │   └── database.php
│   ├── controllers
│   │   ├── AuthController.php
│   │   ├── ReportController.php
│   │   └── UserController.php
│   ├── models
│   │   ├── User.php
│   │   ├── Report.php
│   │   └── Role.php
│   ├── views
│   │   ├── dashboard.php
│   │   ├── report_list.php
│   │   ├── report_detail.php
│   │   ├── user_management.php
│   │   └── layout.php
│   └── helpers
│       └── auth.php
├── storage
│   └── reports
├── composer.json
├── .env.example
└── README.md
```

## Installation
1. Clone the repository to your local machine.
2. Navigate to the project directory.
3. Run `composer install` to install the necessary dependencies.
4. Rename `.env.example` to `.env` and fill in your database credentials.
5. Set up your database and run any necessary migrations.
6. Start the local server and access the application via `http://localhost/agency-reporting-system/public`.

## Usage
- Access the login page at `http://localhost/agency-reporting-system/public/login.php`.
- After logging in, users will be directed to their respective dashboards based on their roles.
- Users can manage reports and user accounts as per their permissions.

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for more details.
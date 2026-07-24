# نظام إدارة المكتبة المدرسية (إدارة الكتب، إجراءات الإعارة، التوصيات)
==========================

## Overview & Project Purpose
---------------------------

نظام إدارة المكتبة المدرسية هو تطبيق إلكتروني مصمم لتحسين إدارة المكتبات المدرسية. يتيح للمدرسين والمدرسين إدارة الكتب، وإجراء الإعارة، وتقديم التوصيات للطلاب. يعتمد النظام على تقنيات البرمجة الحديثة لضمان سهولة الاستخدام والاستقرار.

## Project Structure Mapping
---------------------------

### Directory Structure

bash
.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── book.py
│   │   ├── student.py
│   │   └── teacher.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── book_routes.py
│   │   ├── student_routes.py
│   │   └── teacher_routes.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── book_service.py
│   │   ├── student_service.py
│   │   └── teacher_service.py
│   ├── utils
│   │   ├── __init__.py
│   │   └── database.py
│   └── requirements.txt
├── config
│   ├── __init__.py
│   └── settings.py
├── migrations
│   └── 001_initial_migration.py
├── tests
│   ├── __init__.py
│   ├── test_models.py
│   └── test_routes.py
└── venv


### Database Schema

| Table Name | Description |
| --- | --- |
| books | إدارة الكتب |
| students | إدارة الطلاب |
| teachers | إدارة المدرسين |
| book_borrowings | إجراءات الإعارة |
| book_recommendations | توصيات الكتب |

### Roles

| Role Name | Description |
| --- | --- |
| admin | إدارة النظام |
| teacher | إدارة الكتب والطلاب |
| student | إدارة الحساب الخاص |

## Running the Environment
-------------------------

### Using Docker-Compose

1. Install Docker and Docker-Compose on your machine.
2. Clone the repository using `git clone`.
3. Navigate to the project directory using `cd`.
4. Run `docker-compose up` to start the containers.
5. Access the application using `http://localhost:5000` in your web browser.

### Step-by-Step Instructions

1. Install Docker and Docker-Compose on your machine.
2. Clone the repository using `git clone`.
3. Navigate to the project directory using `cd`.
4. Create a new file named `.env` in the project root directory.
5. Add the following environment variables to the `.env` file:
bash
DB_HOST=localhost
DB_PORT=5432
DB_USER=postgres
DB_PASSWORD=postgres
DB_NAME=library_management

6. Run `docker-compose up` to start the containers.
7. Access the application using `http://localhost:5000` in your web browser.

## Contact Developer Details
---------------------------

* Name: [Your Name]
* Email: [your email]
* GitHub: [your GitHub profile]

Note: This is a basic README template. You should customize it to fit your project's specific needs.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com

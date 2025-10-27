# ✨ Pure PHP Study Tracker API: The Frameworkless Masterpiece

![Aesthetic screenshot of the study tracker Dashboard Showcasing topics and modern UI.](screenshots/hero.png)

## 💡 What is this Project?

This is a professional-grade **REST API** and **Single Page Application (SPA)** built entirely from scratch using only **Pure PHP, MySQL (PDO), HTML, CSS, and Vanilla JavaScript**.

It serves as the ultimate educational blueprint for understanding how secure, modern web applications function *without* relying on heavy frameworks like Laravel, Symfony, React, or Vue. **No Composer, No Dependencies.**

---

## 💎 Features Designed for Security & Performance

| Category | Feature | Impact |
| :--- | :--- | :--- |
| **Backend Core** | **Frameworkless Architecture** | Ultra-lightweight and blisteringly fast API response times. |
| **Security** | **Token-Based Auth** | Secure, stateless user sessions using unique API tokens stored in the database. |
| **Database** | **PDO & Prepared Statements** | 100% protection against SQL Injection for robust data integrity. |
| **API Design** | **Clean RESTful Endpoints** | Predictable, resource-based routing (`/?route=...`) for all CRUD actions. |
| **Frontend** | **Modern Vanilla SPA** | Highly interactive, responsive UI with subtle animations and Dark/Light Mode support. |

---

## 📈 Demo & Screenshots

This project includes rich sample data across multiple user accounts (Bahati, Moses, Albert) to showcase a realistic, utilized system.

| **Login & Auth** | **Dashboard & CRUD** |
| :---: | :---: |
| ![Screenshot: User Login Page](screenshots/Login.png) | ![Screenshot: Study Topics Dashboard](screenshots/dashboard.png) |

---

## 🛠️ Quick Setup (5 Minutes)

1.  **Clone the Repository:**
    ```bash
    git clone [repository_url] php_study_tracker
    ```
2.  **Database:** Create a MySQL database and import the included `db.sql` file.
3.  **Configuration:** Update the database credentials in `api/db.php`.
4.  **API Path:** **Crucially**, update the `API_BASE_URL` in `frontend/script.js` to match your local server path.

    ```javascript
    const API_BASE_URL = 'http://localhost/php_study_tracker/api/index.php'; 
    ```

5.  **Run:** Open `http://localhost/php_study_tracker/frontend/index.html` in your browser.

> **Credentials for Demo:** All sample users use the password `123`.

---

## 🧠 Educational Value: A Roadmap to Full-Stack

This project is a perfect learning tool, clearly demonstrating:

1.  **The API Contract:** How the frontend requests JSON data and the backend delivers it.
2.  **Stateless Sessions:** Managing user authentication and authorization using an API Token (Bearer Token Header).
3.  **Modern CSS:** Implementing responsive design, animations, and aesthetic theming using only CSS Variables and Flexbox/Grid.

---
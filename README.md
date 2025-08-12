# WordPress Multi-Author Knowledge Base System

A custom WordPress-based Knowledge Base solution designed for multi-author environments.  
Includes:
- **Custom Theme** for a clean, responsive KB layout
- **Custom Plugin** for frontend article submission, AJAX live search, and email notifications

---

##  Key Features
- Role-based access (Admin, Editor, Author)
- Frontend article submission (no `wp-admin` for authors)
- AJAX-powered live search with instant results
- Email notifications to editors on new submissions
- Responsive design for desktop and mobile
- Easy to set up locally or on a live server

---

##  Installation
1. **Theme**: Copy the `kb-theme` folder to: wp-content/themes/, Activate it in **Appearance → Themes**.

2. **Plugin**: Copy the `kb-submission` folder to: wp-content/plugins/, Activate it in **Plugins**.

3. Create a page and add: [kb_submission_form]

4. Assign user roles:
- **Author** → Can submit articles
- **Editor** → Receives email notifications, reviews, and publishes

---

##  How to Test
1. Log in as **Author** → Submit an article via the form ( role is of contributor to check the pending publish function ).
2. Log in as **Editor** → Review & publish pending articles.
3. Use the search bar on the homepage to test live search.

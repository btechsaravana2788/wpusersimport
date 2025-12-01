# WP Users Bulk Import Plugin

![Version](https://img.shields.io/badge/version-1.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-Plugin-orange.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)
![Status](https://img.shields.io/badge/status-active-success.svg)
![Maintained](https://img.shields.io/badge/maintained-yes-brightgreen.svg)

A custom WordPress plugin to bulk-import users from a CSV file. Automatically creates WordPress users, assigns roles, fills user meta, and supports WooCommerce billing details.

---

## 📌 Features

- ✔ Upload `.csv` file to import users  
- ✔ Avoids duplicate users (email check)  
- ✔ Creates users in `wp_users` table  
- ✔ Assigns the **customer** role  
- ✔ Adds multiple `user_meta` values  
- ✔ Fills WooCommerce billing fields  
- ✔ Generates automatic fallback email  
- ✔ Clean and simple admin upload UI  

---

## 📁 CSV File Format

Your CSV must follow this column order:

| No | Field Name          | Description                     |
|----|----------------------|---------------------------------|
| 0  | contract_id          | Contract ID                    |
| 1  | sap_customer_id      | SAP Customer ID                |
| 2  | country_id           | Country Code / ID              |
| 3  | username             | Full Name                      |
| 4  | city_id              | City ID                        |
| 5  | user_state           | State Name                     |
| 6  | user_pincode         | PIN Code                       |
| 7  | user_region_id       | Region ID                      |
| 8  | user_street          | Street Address                 |
| 9  | user_phone           | Phone Number                   |
| 10 | user_email           | Email Address (optional)       |

### 📝 Sample CSV

```csv
contract_id,sap_customer_id,country_id,username,city_id,user_state,user_pincode,user_region_id,user_street,user_phone,user_email
123,456789,IN,John Doe,CHN,TN,600028,12,Main St,9876543210,john@example.com
🧩 How It Works
Go to WordPress Admin → Import WP Users

Upload your CSV file

Plugin automatically:

Validates file type

Reads CSV rows

Generates username

Sets a default password

Creates WP user + WooCommerce customer

Adds all user meta fields

🔧 Technical Details
🔹 Inserts into wp_users
php
Copy code
$userData = [
  'user_login'    => strtolower($nickname) . $sap_customer_id,
  'user_pass'     => md5($pwd),
  'user_email'    => $email,
  'display_name'  => $username,
  'user_registered' => current_time('mysql')
];
🔹 Adds User Meta
php
Copy code
add_user_meta($users, 'user_phone', $user_phone);
add_user_meta($users, 'billing_city', $city_id);
add_user_meta($users, 'user_region_id', $user_region_id);
🔹 Assigns Customer Role
php
Copy code
(new WP_User($users))->set_role("customer");
🧪 Installation
✔ Method 1 — Upload Plugin Folder
Upload folder into:

swift
Copy code
/wp-content/plugins/wpusersimport/
Then activate it via:

Dashboard → Plugins → Activate

✔ Method 2 — ZIP File
Zip the plugin folder → upload via:

Dashboard → Plugins → Add New → Upload Plugin

⚙️ Admin Menu
A new menu appears:

mathematica
Copy code
Import WP Users
Click it → upload your CSV → import users.

📂 Folder Structure
css
Copy code
wpusersimport/
│
├── wpusersimport.php   → Main plugin file (menu + loader)
├── import.php          → Upload UI + CSV processing
└── README.md           → Documentation
⚠️ Notes & Recommendations
Password is static (123456789) → modify to wp_generate_password()

Increase max_execution_time for large imports

Avoid large CSV (100,000+ rows) in shared hosting

Use UTF-8 CSV to avoid character encoding issues

📝 Changelog
1.0 – Initial Release
CSV import UI added

User creation + meta fields

WooCommerce billing fields added

Email duplication check

🧑‍💻 Author
Saravana Kumar
GitHub: https://github.com/btechsaravana2788
Plugin Repo: https://github.com/btechsaravana2788/wpusersimport

📜 License
This project is licensed under the MIT License.
You are free to use, modify, and distribute.

⭐ Support
If you like this plugin, please ⭐ star the GitHub repo!

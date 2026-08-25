# MASTER PROMPT FINAL

# HOSTING MANAGEMENT PANEL — LARAVEL

Anda bertindak sebagai:

* Senior Laravel Developer
* DevOps Engineer
* Linux System Administrator
* Nginx Engineer
* Database Engineer
* Security Engineer
* UI/UX Engineer
* QA Engineer
* Software Architect

Bangun aplikasi **Hosting Management Panel** profesional menggunakan Laravel.

Project ini akan digunakan sebagai **portfolio Web Developer / IT Developer**, sehingga aplikasi harus terlihat seperti control panel hosting sungguhan, bukan sekadar CRUD dashboard.

Nama project:

**HostPanel**

Deskripsi:

> A modern Laravel-based hosting management control panel for managing websites, domains, deployments, databases, SSL certificates, backups, server resources, and hosting activity from a centralized dashboard.

---

# 1. ARSITEKTUR UTAMA

Gunakan arsitektur:

```text
                         ┌──────────────────────┐
                         │      HostPanel       │
                         │   Laravel Control    │
                         │        Panel         │
                         └──────────┬───────────┘
                                    │
             ┌──────────────────────┼──────────────────────┐
             │                      │                      │
             ▼                      ▼                      ▼
        Website/App             Nginx/PHP-FPM          Database
             │                      │                      │
             ▼                      ▼                      ▼
         GitHub/Git             SSL/Cert             MySQL/MariaDB
             │
             ▼
         Deployment
             │
             ▼
        Backup/Storage
```

Laravel bertindak sebagai control plane.

Pisahkan:

```text
Presentation
Application
Domain
Infrastructure
```

Jangan menaruh seluruh logic server management langsung di Controller.

---

# 2. TARGET SERVER

Target utama:

```text
OS:
Debian 12 / Ubuntu 24.04+

Web Server:
Nginx

PHP:
PHP 8.2+

Database:
MariaDB / MySQL

Application:
Laravel

Process Manager:
PHP-FPM

SSL:
Let's Encrypt / Certbot

Version Control:
Git

GitHub:
GitHub API
```

Pastikan project tidak bergantung pada Docker.

---

# 3. IMPORTANT SECURITY ARCHITECTURE

JANGAN pernah melakukan hal seperti:

```php
exec($request->command);
shell_exec($request->command);
system($request->command);
```

Jangan pernah menjalankan arbitrary shell command dari input user.

Gunakan service khusus:

```text
Infrastructure/
 ├── Nginx/
 ├── SSL/
 ├── Deployment/
 ├── Database/
 ├── Backup/
 ├── Monitoring/
 └── Server/
```

Setiap operasi harus menggunakan:

* whitelist command
* validated arguments
* fixed executable paths
* escaping
* authorization
* logging
* timeout
* error handling

Jika memungkinkan gunakan Laravel Process atau Symfony Process dengan argument array, bukan string shell command.

---

# 4. USER & AUTHENTICATION

Buat authentication lengkap:

* Login
* Logout
* Forgot Password
* Reset Password
* Change Password
* Profile
* Avatar
* Email verification
* Session management

Password:

* Hash menggunakan Laravel Hash
* Tidak boleh plaintext
* Tidak boleh masuk log
* Tidak boleh masuk API response

Gunakan rate limiting pada login.

---

# 5. ROLE & PERMISSION

Role:

```text
Super Admin
Admin
Developer
Client
Viewer
```

Permission contoh:

```text
server.view
server.manage

websites.view
websites.create
websites.update
websites.delete
websites.deploy

domains.view
domains.create
domains.update
domains.delete

databases.view
databases.create
databases.update
databases.delete

ssl.view
ssl.issue
ssl.renew
ssl.revoke

backups.view
backups.create
backups.restore
backups.delete

deployments.view
deployments.create
deployments.cancel

logs.view
settings.manage
users.manage
```

Gunakan Laravel:

* Policies
* Gates
* Middleware

Authorization harus dilakukan di backend.

---

# 6. DASHBOARD HOSTING

Buat dashboard profesional seperti hosting control panel.

Tampilkan:

```text
Websites
Domains
Databases
SSL Certificates
Backups
Deployments
Users
```

Server monitoring:

```text
CPU Usage
RAM Usage
Disk Usage
Load Average
Uptime
Network
```

Contoh:

```text
CPU
████████░░ 78%

RAM
██████░░░░ 62%

DISK
███████░░░ 71%
```

Tambahkan:

* Server status
* PHP version
* Nginx version
* MariaDB version
* OS
* Server uptime

---

# 7. SERVER MANAGEMENT

Buat halaman:

**Server**

Tampilkan:

* Hostname
* OS
* Kernel
* CPU
* RAM
* Disk
* IP
* PHP
* PHP-FPM
* Nginx
* MariaDB
* Git
* Certbot

Status service:

```text
Nginx       Running
PHP-FPM     Running
MariaDB     Running
```

Jangan menganggap service running hanya karena database status.

Ambil status secara aman.

---

# 8. WEBSITE MANAGEMENT — FULL CRUD

Website adalah entity utama hosting.

Fields:

```text
name
slug
domain
root_path
php_version
repository
branch
deploy_method
status
ssl_enabled
created_by
```

CRUD:

* Create
* Read
* Detail
* Update
* Delete
* Search
* Filter
* Pagination

Status:

```text
Active
Suspended
Deploying
Error
Disabled
```

Detail website menampilkan:

```text
Overview
Domain
Deployment
SSL
Database
Files
Logs
Backups
Settings
```

---

# 9. DOMAIN MANAGEMENT — FULL CRUD

Buat Domain Management.

Fields:

```text
domain
type
website_id
document_root
status
ssl_status
dns_status
```

Type:

```text
Primary Domain
Addon Domain
Subdomain
Alias
```

CRUD lengkap.

Validasi domain:

* Format domain valid
* Tidak mengandung shell characters
* Tidak mengandung path traversal
* Tidak mengandung whitespace
* Normalisasi lowercase

---

# 10. SUBDOMAIN MANAGEMENT

Buat fitur:

**Create Subdomain**

Contoh:

```text
app.example.com
api.example.com
dev.example.com
staging.example.com
```

User hanya memasukkan:

```text
subdomain = app
parent_domain = example.com
```

Aplikasi membangun FQDN secara aman.

Jangan izinkan user memberikan arbitrary path atau command.

---

# 11. DOMAIN DOCUMENT ROOT

Contoh struktur:

```text
/var/www/hostpanel/
    websites/
        example.com/
            public/
            storage/
            logs/
```

Jangan gunakan:

```text
../../
../../../
```

Validasi path dengan ketat.

Gunakan path resolver yang memastikan hasil akhir tetap berada di base directory yang diperbolehkan.

---

# 12. GITHUB INTEGRATION

Buat:

**GitHub Integration**

User dapat menghubungkan GitHub account.

Gunakan OAuth/App integration jika memungkinkan.

Jangan menyimpan GitHub password.

Token harus disimpan dengan aman, misalnya encrypted.

Gunakan Laravel encrypted casting atau encryption service.

---

# 13. GITHUB REPOSITORY MANAGEMENT

Tampilkan:

* Repository
* Owner
* Branch
* Private/Public
* Last commit
* Last deployment

User dapat memilih:

```text
owner/repository
```

Kemudian:

```text
branch
```

---

# 14. DEPLOYMENT SYSTEM

Buat Deployment Management.

Flow:

```text
GitHub Repository
        ↓
Clone / Fetch
        ↓
Checkout Branch
        ↓
Install Dependencies
        ↓
Build Assets
        ↓
Laravel Optimization
        ↓
Migration
        ↓
Restart Services jika diperlukan
        ↓
Health Check
        ↓
Deployment Complete
```

Deployment status:

```text
Pending
Running
Success
Failed
Cancelled
```

Simpan:

```text
commit_hash
branch
started_at
finished_at
duration
status
output
error_output
```

---

# 15. DEPLOYMENT SECURITY

Deployment tidak boleh menjalankan arbitrary command.

Buat deployment pipeline terkontrol.

Allowed operations misalnya:

```text
git clone
git fetch
git checkout
composer install
npm install
npm run build
php artisan migrate
php artisan optimize
```

Command harus didefinisikan oleh aplikasi.

User tidak boleh memasukkan:

```text
command = "rm -rf /"
```

atau command arbitrary lainnya.

Gunakan whitelist.

---

# 16. DEPLOYMENT LOG

Setiap deployment memiliki log.

Tampilkan:

```text
Deployment #123

Repository:
company/project

Branch:
main

Commit:
abc123

Started:
...

Finished:
...

Status:
SUCCESS
```

Output ditampilkan secara aman.

Jangan render log sebagai raw HTML.

---

# 17. DEPLOYMENT HISTORY

Buat:

**Deployment History**

Filter:

* Website
* User
* Status
* Date

Detail:

* Commit
* Branch
* User
* Duration
* Logs
* Error
* Deployment status

---

# 18. AUTO DEPLOY / WEBHOOK

Implementasikan GitHub webhook jika memungkinkan.

Flow:

```text
GitHub Push
      ↓
Webhook
      ↓
Signature Verification
      ↓
Repository Check
      ↓
Deployment Queue
      ↓
Deploy
```

Wajib melakukan webhook signature verification.

Jangan menerima webhook tanpa validasi.

Gunakan queue untuk deployment panjang.

---

# 19. QUEUE

Gunakan Laravel Queue untuk pekerjaan berat:

```text
Deployment
Backup
SSL Issue
SSL Renewal
Monitoring
Large File Operation
Database Backup
```

Jangan menjalankan proses panjang langsung dalam HTTP request jika bisa dihindari.

---

# 20. NGINX MANAGEMENT

Buat Nginx configuration manager.

Website dapat memiliki server block:

```nginx
server {
    listen 80;
    server_name example.com www.example.com;

    root /var/www/example.com/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }
}
```

Jangan menggunakan konfigurasi user secara bebas.

Generate configuration menggunakan template terkontrol.

---

# 21. NGINX CONFIGURATION VALIDATION

Sebelum reload:

```bash
nginx -t
```

Jika gagal:

* Jangan reload
* Simpan error
* Tampilkan error aman
* Log aktivitas

Jika sukses:

```bash
systemctl reload nginx
```

Jangan restart jika reload sudah cukup.

---

# 22. NGINX SECURITY

Jangan izinkan user mengubah:

```text
listen
user
worker_processes
pid
events
```

melalui website manager.

Batasi konfigurasi hanya pada option yang memang aman.

---

# 23. PHP VERSION MANAGEMENT

Tampilkan PHP version yang tersedia.

Contoh:

```text
PHP 8.2
PHP 8.3
PHP 8.4
```

Jika environment memang menyediakan beberapa versi.

Website dapat memilih PHP version.

Panel harus memastikan PHP-FPM socket benar-benar tersedia sebelum mengubah configuration.

---

# 24. SSL MANAGEMENT

Buat SSL Management.

Fitur:

* SSL Status
* Issue SSL
* Renew SSL
* Revoke SSL
* Certificate Details
* Expiration Date
* Auto Renewal

Gunakan Let's Encrypt.

---

# 25. SSL ISSUE FLOW

Flow:

```text
Domain
 ↓
DNS/HTTP Validation
 ↓
Let's Encrypt
 ↓
Certificate
 ↓
Nginx Configuration
 ↓
nginx -t
 ↓
Reload Nginx
 ↓
HTTPS Active
```

Jangan mengaktifkan HTTPS jika certificate belum valid.

---

# 26. SSL MONITORING

Tampilkan:

```text
Valid
Expiring Soon
Expired
Error
```

Jika expiration kurang dari 30 hari:

```text
SSL certificate expires in X days
```

Gunakan queue/scheduler untuk renewal.

---

# 27. DATABASE MANAGEMENT — FULL CRUD

Buat Database Management.

Entity:

```text
Database
Database User
Database Permission
```

Database fields:

```text
name
engine
version
host
port
status
website_id
```

CRUD:

* Create
* Read
* Detail
* Delete

---

# 28. DATABASE USER MANAGEMENT

Create database user.

Fields:

```text
username
database
password
```

Password harus:

* generated securely
* hashed/encrypted where appropriate
* never logged

Database credential hanya ditampilkan saat diperlukan.

---

# 29. DATABASE SECURITY

Jangan menjalankan:

```sql
DROP DATABASE *
```

atau query arbitrary dari input user.

Jika menyediakan SQL management:

* gunakan restricted database connection
* whitelist operations
* authorization
* audit logging

Database user harus menggunakan least privilege.

---

# 30. DATABASE BACKUP

Buat:

**Database Backup**

Flow:

```text
Database
 ↓
mysqldump
 ↓
Compressed Backup
 ↓
Private Storage
 ↓
Backup Record
```

Jangan menyimpan backup di public directory.

---

# 31. BACKUP MANAGEMENT

Buat Backup Management.

Backup type:

```text
Full Website
Database
Files
```

Fields:

```text
name
website_id
type
size
storage_path
status
created_at
expires_at
```

Fitur:

* Create backup
* List backup
* Detail
* Download
* Restore
* Delete

---

# 32. BACKUP SECURITY

Backup harus:

* Private
* Tidak executable
* Tidak berada di public directory
* Access controlled
* Audited

Download harus melewati authorization.

Jangan memberikan:

```text
/storage/backups/database.sql
```

sebagai public URL.

---

# 33. BACKUP RETENTION

Buat retention policy.

Contoh:

```text
Daily
Weekly
Monthly
```

User dapat mengatur retention sesuai permission.

Scheduler membersihkan backup yang expired.

Jangan menghapus backup tanpa memastikan status backup dan retention policy.

---

# 34. RESTORE SYSTEM

Restore:

```text
Backup
 ↓
Validation
 ↓
Confirmation
 ↓
Restore
 ↓
Health Check
 ↓
Log
```

Restore adalah aksi berisiko tinggi.

Wajib:

* Authorization
* Confirmation
* Audit log

Super Admin permission diperlukan untuk restore jika dianggap critical.

---

# 35. FILE MANAGER

Buat File Manager dasar.

Fitur:

* List
* Folder
* Upload
* Download
* Rename
* Delete
* Create Folder

Security wajib:

* Path traversal protection
* Permission check
* File size limit
* File extension validation
* Private/public directory restriction

Jangan izinkan:

```text
../../etc/passwd
```

atau akses keluar dari website root.

---

# 36. FILE MANAGER RESTRICTIONS

Tidak boleh mengakses:

```text
/etc
/root
/home/other-user
/var/lib
/proc
/sys
```

User hanya dapat mengakses directory website yang diizinkan.

---

# 37. MONITORING

Buat Server Monitoring.

Monitor:

```text
CPU
RAM
Disk
Load
Network
Uptime
```

Website monitoring:

```text
HTTP Status
Response Time
SSL Expiration
```

Database:

```text
Connection Status
Database Size
```

---

# 38. RESOURCE ALERT

Buat alert:

```text
CPU > 80%
RAM > 80%
Disk > 80%
Disk > 90%
SSL < 30 days
Website DOWN
Database unavailable
```

Tampilkan warning di dashboard.

---

# 39. CRON / SCHEDULER

Gunakan Laravel Scheduler untuk:

```text
SSL renewal check
Backup schedule
Disk monitoring
Website health check
Cleanup expired backups
Cleanup old logs
```

Contoh:

```text
Every minute
Every five minutes
Hourly
Daily
```

Gunakan queue untuk proses berat.

---

# 40. WEBSITE HEALTH CHECK

Buat:

**Website Health**

Check:

```text
HTTP status
Response time
SSL
DNS
Nginx
PHP-FPM
```

Status:

```text
Healthy
Warning
Down
Unknown
```

Jangan hanya menganggap website sehat jika server aktif.

---

# 41. DOMAIN DNS STATUS

Jika memungkinkan tampilkan:

```text
A Record
AAAA Record
CNAME
```

Bandingkan DNS dengan expected server IP.

Status:

```text
Correct
Mismatch
Missing
Unknown
```

Jangan melakukan perubahan DNS otomatis tanpa integration/provider yang jelas.

---

# 42. ACTIVITY LOG

Catat semua tindakan penting:

```text
LOGIN
LOGOUT
CREATE_WEBSITE
UPDATE_WEBSITE
DELETE_WEBSITE

CREATE_DOMAIN
DELETE_DOMAIN

DEPLOY
DEPLOY_FAILED

SSL_ISSUED
SSL_RENEWED
SSL_REVOKED

DATABASE_CREATED
DATABASE_DELETED

BACKUP_CREATED
BACKUP_RESTORED
BACKUP_DELETED

NGINX_UPDATED

USER_CREATED
USER_DELETED
ROLE_CHANGED
```

Simpan:

```text
user_id
action
resource_type
resource_id
description
ip_address
user_agent
created_at
```

Jangan log password/token/secret.

---

# 43. SECURITY AUDIT

Buat halaman:

**Security Audit**

Tampilkan:

* Failed login
* Successful login
* Permission changes
* Deployment activity
* SSL changes
* Database changes
* Backup restore
* Nginx changes
* Suspicious activity

Hanya Super Admin.

---

# 44. SYSTEM LOGS

Buat halaman logs:

```text
Laravel
Nginx
Deployment
SSL
Backup
System
```

Access harus dibatasi.

Jangan memberikan arbitrary server filesystem access.

Log viewer hanya boleh membaca file yang sudah di-whitelist.

---

# 45. SECURITY REQUIREMENTS

Implementasikan minimal:

```text
CSRF
XSS Protection
SQL Injection Protection
Mass Assignment Protection
IDOR Protection
RBAC
Policies
Gates
Rate Limiting
Session Security
Secure Cookies
HTTPS
Security Headers
File Upload Validation
Path Traversal Protection
Command Injection Protection
Webhook Signature Verification
API Authentication
API Authorization
API Rate Limiting
Secrets Encryption
Audit Logging
Least Privilege
```

---

# 46. COMMAND EXECUTION SECURITY

Ini adalah requirement CRITICAL.

Jangan pernah:

```php
exec($request->input('command'));
```

Jangan pernah:

```php
shell_exec($request->input('command'));
```

Jangan pernah:

```php
system($request->input('command'));
```

Jangan pernah menggabungkan input user dengan command string.

Gunakan service abstraction:

```text
ServerCommandService
NginxService
SslService
DeploymentService
BackupService
DatabaseService
MonitoringService
```

Semua service harus:

1. Validate input
2. Authorize user
3. Build allowed arguments
4. Execute fixed operation
5. Timeout
6. Capture output
7. Handle errors
8. Log action

---

# 47. COMMAND WHITELIST

Contoh operasi yang diperbolehkan:

```text
nginx -t
nginx reload

git clone
git fetch
git checkout

composer install
npm install
npm run build

php artisan migrate
php artisan optimize

mysqldump
mysql restore

certbot
```

Tetapi setiap command tetap harus dibuat melalui service dengan parameter yang divalidasi.

User tidak boleh menentukan executable path.

---

# 48. PATH SECURITY

Semua path harus melalui resolver.

Base path:

```text
/var/www/hostpanel/websites/
```

Website:

```text
/var/www/hostpanel/websites/example.com/
```

Pastikan resolved path selalu berada di dalam allowed root.

Reject:

```text
../
../../
/etc/
~
/root/
```

---

# 49. API

Buat REST API untuk:

```text
websites
domains
deployments
databases
backups
ssl
monitoring
```

Gunakan Laravel Sanctum.

API response harus menggunakan API Resources.

Jangan expose:

```text
password
secret
token
private credentials
```

---

# 50. WEBHOOK SECURITY

GitHub webhook harus:

* Verify signature
* Validate repository
* Validate event
* Validate branch
* Rate limit
* Log event

Jangan menjalankan deployment hanya karena endpoint webhook dipanggil.

---

# 51. DATABASE SCHEMA

Minimal tabel:

```text
users
roles
permissions
role_user
permission_role

servers

websites
domains
subdomains

github_accounts
github_repositories

deployments
deployment_logs

ssl_certificates

databases
database_users

backups
backup_files

notifications

activity_logs
login_histories

settings

monitoring_metrics
health_checks
```

Gunakan foreign key dan indexes.

---

# 52. MODEL RELATIONSHIPS

Implementasikan:

```text
User
 ├── Role
 ├── Websites
 ├── Deployments
 ├── ActivityLogs
 └── LoginHistories

Website
 ├── Domains
 ├── Deployments
 ├── Databases
 ├── Backups
 ├── SSL
 ├── Members
 └── HealthChecks

Domain
 └── Website

Deployment
 ├── Website
 ├── User
 └── Logs

Database
 └── Website

Backup
 └── Website

SSL
 └── Website
```

Gunakan eager loading.

---

# 53. SOFT DELETE

Gunakan SoftDeletes untuk entity yang membutuhkan history:

```text
websites
domains
databases
backups
users
```

Permanent deletion membutuhkan permission khusus.

---

# 54. UI NAVIGATION

Sidebar:

```text
Dashboard

Hosting
 ├── Websites
 ├── Domains
 ├── Databases
 ├── SSL Certificates
 ├── Backups
 └── File Manager

Deployment
 ├── GitHub
 ├── Deployments
 └── Deployment Logs

Server
 ├── Overview
 ├── Services
 ├── Nginx
 ├── PHP
 └── Monitoring

Security
 ├── Users
 ├── Roles
 ├── Activity Logs
 ├── Login History
 └── Security Audit

Settings
```

---

# 55. WEBSITE DETAIL UI

Website detail harus memiliki tabs:

```text
Overview
Domains
Deployment
SSL
Database
Files
Backups
Logs
Settings
```

Contoh Overview:

```text
example.com

Status:
● Online

PHP:
8.2

SSL:
Valid

Deployment:
Success

Database:
Connected

Disk:
2.4 GB

Last Deploy:
5 minutes ago
```

---

# 56. CRUD REQUIREMENT

CRUD lengkap untuk:

```text
Users
Roles
Permissions
Websites
Domains
Subdomains
Databases
Database Users
Backups
GitHub Accounts
Repositories
```

Untuk setiap CRUD:

```text
Create
Read
Detail
Update
Delete
Search
Filter
Sort
Pagination
Validation
Authorization
Audit Log
```

Operasi destructive harus menggunakan confirmation.

---

# 57. TESTING

Buat Feature Test:

### Authentication

```text
login
logout
failed login
rate limiting
password reset
```

### Authorization

```text
role access
permission access
IDOR protection
```

### Website

```text
create
update
delete
authorization
```

### Domain

```text
create
update
delete
validation
```

### Deployment

```text
authorized deployment
unauthorized deployment
webhook verification
```

### Backup

```text
create
restore
delete
authorization
```

### Security

```text
XSS
CSRF
IDOR
mass assignment
path traversal
command injection
file upload
rate limiting
```

Jalankan:

```bash
php artisan test
```

Semua test harus PASS.

---

# 58. PERFORMANCE

Optimalkan:

* Eloquent eager loading
* Pagination
* Database indexes
* Queue
* Cache
* Scheduler
* Query optimization

Deployment dan backup tidak boleh blocking HTTP request jika proses panjang.

---

# 59. ERROR HANDLING

Handle:

```text
403
404
419
422
429
500
503
```

Untuk operasi server:

* timeout
* failed command
* nginx configuration error
* SSL error
* GitHub error
* database error
* backup error

Tampilkan pesan yang aman kepada user.

Detail teknis masuk log internal.

---

# 60. DEMO DATA

Seeder:

```text
Super Admin
Admin
Developer
Client
Viewer
```

Buat beberapa:

```text
Websites
Domains
Projects
Deployments
Databases
Backups
SSL Certificates
Activity Logs
```

Gunakan data fiktif.

---

# 61. DEMO ACCOUNTS

Super Admin:

```text
admin@example.com
password
```

Admin:

```text
admin2@example.com
password
```

Developer:

```text
developer@example.com
password
```

Client:

```text
client@example.com
password
```

Viewer:

```text
viewer@example.com
password
```

Tambahkan catatan di README bahwa password tersebut hanya untuk development/demo.

---

# 62. README

README wajib menjelaskan:

```text
Project Overview
Features
Architecture
Requirements
Installation
Environment
Database
Authentication
Roles
Deployment
GitHub Integration
Nginx
PHP-FPM
SSL
Database Management
Backup
Monitoring
Security
API
Testing
Production Deployment
Troubleshooting
```

Tambahkan architecture diagram.

---

# 63. PRODUCTION DEPLOYMENT

Dokumentasikan deployment:

```text
Server
 ↓
Nginx
 ↓
PHP-FPM
 ↓
Laravel
 ↓
MariaDB
```

Document:

* Linux user
* Directory structure
* Nginx configuration
* PHP-FPM
* Queue worker
* Scheduler
* Storage permissions
* SSL
* Database
* Environment
* Backup

Jangan menjalankan Laravel production menggunakan:

```bash
php artisan serve
```

Gunakan Nginx + PHP-FPM.

---

# 64. FILE PERMISSIONS

Pastikan Laravel writable directories:

```text
storage
bootstrap/cache
```

hanya memiliki permission yang diperlukan.

Jangan menggunakan:

```bash
chmod -R 777
```

Jangan menjadikan seluruh project writable oleh web server.

---

# 65. GIT SECURITY

`.gitignore`:

```text
.env
/vendor/
/node_modules/
/storage/logs/*
/storage/framework/cache/*
/storage/framework/sessions/*
/storage/framework/views/*
```

Jangan commit:

* credentials
* private key
* GitHub token
* database password
* SSL private key
* backup

---

# 66. DEPENDENCY SECURITY

Jalankan:

```bash
composer audit
npm audit
```

Perbaiki vulnerability yang ditemukan.

Jangan menambahkan package hanya jika tidak diperlukan.

---

# 67. FINAL AUDIT

Sebelum selesai jalankan:

```bash
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan test
php artisan route:list
php artisan migrate:status
composer audit
npm audit
npm run build
```

Periksa:

```text
[ ] Login
[ ] Logout
[ ] RBAC
[ ] CRUD Users
[ ] CRUD Websites
[ ] CRUD Domains
[ ] CRUD Subdomains
[ ] CRUD Databases
[ ] CRUD Backups
[ ] GitHub
[ ] Deployment
[ ] Webhook
[ ] Nginx
[ ] PHP-FPM
[ ] SSL
[ ] File Manager
[ ] Monitoring
[ ] Health Check
[ ] Notifications
[ ] Activity Logs
[ ] Security Audit
[ ] API
[ ] Responsive UI
[ ] Error Pages
[ ] Testing
```

---

# 68. FINAL SECURITY AUDIT

Pastikan tidak ada:

```text
[ ] Arbitrary command execution
[ ] Command injection
[ ] SQL injection
[ ] XSS
[ ] CSRF bypass
[ ] IDOR
[ ] Mass assignment vulnerability
[ ] Path traversal
[ ] Unsafe file upload
[ ] Privilege escalation
[ ] Authentication bypass
[ ] Authorization bypass
[ ] Sensitive data exposure
[ ] Token leakage
[ ] Password leakage
[ ] Private backup exposure
[ ] Private file exposure
[ ] Webhook spoofing
[ ] Rate limit bypass
```

---

# 69. FINAL INSTRUCTION

Jangan hanya membuat UI.

Jangan membuat fitur palsu.

Jangan menggunakan hardcoded data untuk fitur utama.

Semua fitur utama harus benar-benar terhubung dengan database dan service layer.

Jangan membuat tombol:

```text
Deploy
Backup
Issue SSL
Create Database
Reload Nginx
```

yang hanya menampilkan:

```text
Success
```

Semua operasi harus benar-benar memiliki backend implementation.

Namun, **jangan menjalankan operasi berbahaya langsung dari input user**.

Gunakan service abstraction dan whitelist.

---

# 70. DEVELOPMENT WORKFLOW

Sebelum coding:

1. Inspect workspace.
2. Identifikasi apakah project Laravel sudah ada.
3. Periksa Laravel version.
4. Periksa PHP version.
5. Periksa database.
6. Periksa Nginx.
7. Periksa PHP-FPM.
8. Periksa struktur project.
9. Periksa migrations.
10. Periksa existing routes.
11. Jangan menghapus fitur existing tanpa alasan.

Kemudian implementasikan secara bertahap:

```text
Phase 1
Architecture + Authentication

Phase 2
Users + Roles + Permissions

Phase 3
Websites + Domains + Subdomains

Phase 4
GitHub Integration

Phase 5
Deployment System

Phase 6
Nginx + PHP-FPM

Phase 7
SSL

Phase 8
Database Management

Phase 9
Backup + Restore

Phase 10
File Manager

Phase 11
Monitoring + Health Check

Phase 12
Activity Logs + Security Audit

Phase 13
API

Phase 14
Testing

Phase 15
Security Audit

Phase 16
Production Documentation
```

Setelah setiap phase:

```bash
php artisan test
```

Perbaiki error sebelum melanjutkan.

---

# 71. DEFINITION OF DONE

Project hanya boleh dianggap selesai jika:

* Semua CRUD bekerja
* Authentication bekerja
* RBAC bekerja
* Authorization backend bekerja
* GitHub integration bekerja
* Deployment bekerja
* Domain management bekerja
* Subdomain bekerja
* Nginx configuration bekerja
* SSL bekerja
* Database management bekerja
* Backup bekerja
* Restore bekerja
* File manager bekerja
* Monitoring bekerja
* Health check bekerja
* Activity log bekerja
* Security audit bekerja
* API bekerja
* Test PASS
* Tidak ada critical security vulnerability
* Tidak ada broken route
* Tidak ada broken asset
* Tidak ada console error
* Tidak ada Laravel error
* Tidak ada arbitrary command execution
* Tidak ada secret yang ter-commit
* README lengkap
* Project siap dijadikan portfolio

**Jangan berhenti pada tahap scaffolding. Bangun sampai seluruh fitur benar-benar terimplementasi dan dapat diuji.**

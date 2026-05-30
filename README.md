# Offer Management Platform

A full-stack application built with **Laravel (REST API)** and **React (SPA)** for managing vendor offers and customer applications with tracking system.

---

# Tech Stack

## Backend
- Laravel 12
- Sanctum Authentication
- MySQL
- REST API

## Frontend
- React (Vite)
- Axios
- React Router

---

#  Features

##  Admin
- Manage Vendors
- Create / Update Offers
- Control offer lifecycle (draft, live, paused, closed)
- View all customer applications
- Approve / Reject applications

##  Customer
- Register / Login
- Browse live offers
- Apply to offers (once only)
- Track application status

##  System Features
- Token-based authentication (Sanctum)
- Role-based access (Admin / Customer)
- Postback system (external API callback)
- Tracking token per application
- Pagination support

---

#  Database Structure

- users
- vendors
- offers
- applications

---

#  Authentication

Uses Laravel Sanctum

### Login Response
```json
{
  "token": "your_token_here"
}
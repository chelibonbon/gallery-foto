# 📸 Gallery Foto - Photo Gallery Application

A modern, feature-rich photo gallery application built with Laravel 12, featuring a beautiful blue-themed folder view interface inspired by file management systems.

## 🎯 Project Overview

This is a complete photo gallery web application that allows users to:
- Register, login, and manage their accounts
- Create and organize photo albums
- Upload, view, and manage photos
- Comment on and like photos
- Browse photos in an intuitive folder-style interface

## 🛠️ Technical Requirements

### Backend Stack
- **Framework**: Laravel 12
- **PHP**: ^8.2
- **Database**: MySQL/SQLite
- **Authentication**: Laravel's built-in auth system

### Frontend Stack
- **CSS Framework**: Tailwind CSS
- **JavaScript**: Alpine.js (for interactivity)
- **UI Theme**: Blue-themed folder view design

### Key Features
- ✅ User authentication (Register, Login, Logout)
- ✅ Photo upload and management
- ✅ Album creation and organization
- ✅ Photo commenting system
- ✅ Photo liking system
- ✅ Responsive blue-themed UI
- ✅ File storage management

## 📁 Database Schema

The application uses the following database tables:

### `gallery_user`
- `UserID` (Primary Key)
- `Username`, `Password`, `Email`, `NamaLengkap`, `Alamat`

### `gallery_album`
- `AlbumID` (Primary Key)
- `NamaAlbum`, `Deskripsi`, `TanggalDibuat`, `UserID` (Foreign Key)

### `gallery_foto`
- `FotoID` (Primary Key)
- `JudulFoto`, `DeskripsiFoto`, `TanggalUnggah`, `LokasiFile`
- `AlbumID` (Foreign Key), `UserID` (Foreign Key)

### `gallery_komentarfoto`
- `KomentarID` (Primary Key)
- `FotoID`, `UserID`, `IsiKomentar`, `TanggalKomentar`

### `gallery_likefoto`
- `LikeID` (Primary Key)
- `FotoID`, `UserID`, `TanggalLike`

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- Database (MySQL or SQLite)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd galleryfoto
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   - Configure your database in `.env` file
   - Run migrations:
   ```bash
   php artisan migrate
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🎨 UI/UX Design

### Design Philosophy
- **Blue-themed color scheme** for a professional, calming interface
- **Folder view layout** inspired by file managers for intuitive navigation
- **Responsive design** that works on all devices
- **Modern, clean interface** with smooth interactions

### Key UI Components
- Album folders with preview thumbnails
- Grid view for photos within albums
- Modal views for photo details
- Floating action buttons for quick actions
- Smooth transitions and micro-interactions

## 📱 Features & Functionality

### User Management
- User registration with validation
- Secure login/logout system
- Profile management

### Album Management
- Create new albums with descriptions
- Organize photos into albums
- Delete albums (with confirmation)

### Photo Management
- Upload photos with titles and descriptions
- View photos in grid or detail view
- Delete photos (with confirmation)
- Photo metadata display

### Social Features
- Comment on photos
- Like/unlike photos
- View like counts and comments

## 🔄 Development Workflow

### Available Scripts
- `composer run setup` - Complete project setup
- `composer run dev` - Development server with hot reload
- `composer run test` - Run test suite

### Project Structure
```
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── AlbumController.php
│   ├── PhotoController.php
│   └── CommentController.php
├── Models/
│   ├── User.php
│   ├── Album.php
│   ├── Photo.php
│   ├── Comment.php
│   └── Like.php
resources/
├── views/
│   ├── auth/
│   ├── albums/
│   ├── photos/
│   └── components/
└── css/
    └── app.css
```

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📝 Documentation

- **API Documentation**: Available in the codebase
- **Database Schema**: See migrations in `database/migrations/`
- **UI Components**: See Blade templates in `resources/views/`

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com/)
- UI styled with [Tailwind CSS](https://tailwindcss.com/)
- Icons from [Heroicons](https://heroicons.com/)

---

**Gallery Foto** - Your modern photo gallery solution 📸✨

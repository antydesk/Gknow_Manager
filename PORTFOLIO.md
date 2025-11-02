# 💼 Portfolio Project - GKnow

## 👨‍💻 About This Project

This is a **portfolio demonstration project** showcasing professional skills in full-stack web development.

---

## 🎯 Purpose

This project was created to demonstrate:

### Technical Skills:
- ✅ **Backend Development** - Laravel 10.x architecture
- ✅ **Frontend Development** - Livewire, Alpine.js, Tailwind CSS
- ✅ **Database Design** - Complex relational database schema
- ✅ **UI/UX** - Modern admin panel with Filament
- ✅ **Real-time Features** - Live updates and notifications
- ✅ **Security** - Role-based access control (RBAC)
- ✅ **Internationalization** - Multi-language support
- ✅ **File Management** - Media library integration
- ✅ **API Development** - RESTful endpoints
- ✅ **Code Quality** - Clean architecture and best practices

### Project Management Skills:
- ✅ Kanban/Agile methodology implementation
- ✅ Complex workflow design
- ✅ Team collaboration features
- ✅ Time tracking systems
- ✅ Reporting and analytics

---

## 🏗️ Architecture Highlights

### Design Patterns Used:
- **Repository Pattern** - For data access abstraction
- **Observer Pattern** - For event handling (ProjectObserver, TicketObserver, etc.)
- **Factory Pattern** - For model factories and testing
- **Policy Pattern** - For authorization logic
- **Service Pattern** - For business logic separation

### Key Features Implemented:

#### 1. Dynamic Kanban Board Generation
- Auto-generation of board classes from templates
- Dynamic status columns
- Drag-and-drop functionality
- Real-time updates

#### 2. Advanced Filtering System
- Multi-criteria filtering
- Session-based filter persistence
- Dynamic query building
- Soft delete support

#### 3. Media Management
- Multiple file upload
- Image editing
- Video support
- Secure storage

#### 4. Notification System
- Real-time notifications
- Email notifications
- Database notifications
- Customizable channels

#### 5. Access Control
- Granular permissions
- Role-based access
- Policy-based authorization
- Custom middleware

---

## 📊 Technical Stack

### Backend:
- **Framework:** Laravel 10.x
- **Admin Panel:** Filament 3.x
- **ORM:** Eloquent
- **Database:** PostgreSQL/MySQL
- **Authentication:** Laravel Sanctum
- **Authorization:** Spatie Permission

### Frontend:
- **Components:** Livewire 3.x
- **JavaScript:** Alpine.js
- **CSS:** Tailwind CSS
- **Icons:** Heroicons
- **UI Library:** Filament Components

### Additional Libraries:
- **Media:** Spatie Media Library
- **Comments:** Parallax Comments
- **Calendar:** Filament Full Calendar
- **Kanban:** Mokhosh Kanban
- **Localization:** Multi-language support

---

## 💻 Code Quality Metrics

- **Lines of Code:** ~30,000+
- **Files:** 326
- **Models:** 19
- **Resources:** 11
- **Migrations:** 36
- **Policies:** 11
- **Observers:** 8
- **Seeders:** 3
- **Languages:** 3 (EN, RU, HY)

---

## 🎨 Features Showcase

### 1. Project Management
```php
// Complex relationships
public function users(): BelongsToMany
public function tickets(): HasMany
public function statuses(): HasMany
public function board(): HasOne
```

### 2. Real-time Kanban
```php
// Live status updates
public function onStatusChanged(string|int $recordId, string $status, ...)
public function onSortChanged(string|int $recordId, ...)
```

### 3. Advanced Querying
```php
// Dynamic filters with query builder
protected function applyFilters(Builder $query): Builder
```

### 4. File Handling
```php
// Spatie Media Library integration
$ticket->addMedia($file)->toMediaCollection('ticket');
```

---

## 🚀 Live Demo

**Note:** This is a demonstration project. Live demo may be available upon request.

To run locally:
```bash
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve
```

Default credentials (after seeding):
- Email: `admin@example.com`
- Password: `password`

---

## 📸 Screenshots

*(Add screenshots here if needed for portfolio)*

---

## 🎓 What I Learned

Through this project, I gained experience in:

1. **Laravel Ecosystem** - Deep understanding of Laravel components
2. **Admin Panel Development** - Custom Filament resources and pages
3. **Real-time Features** - Livewire and WebSocket integration
4. **Complex Data Models** - Many-to-many relationships, polymorphic relations
5. **UI/UX Design** - Creating intuitive interfaces
6. **Security** - Implementing comprehensive access control
7. **Performance** - Query optimization and caching
8. **Testing** - Writing unit and feature tests
9. **Documentation** - Creating comprehensive user guides
10. **DevOps** - Deployment and server configuration

---

## 👤 Author

**Name:** Gagik  
**GitHub:** [@antydesk](https://github.com/antydesk)  
**Email:** babayagagik@gmail.com  
**LinkedIn:** [Your LinkedIn]  
**Portfolio:** [Your Website]

---

## 📜 License & Usage

This project is protected by a **Proprietary Portfolio License**.

✅ **You CAN:**
- View the code for evaluation
- Run it locally for testing
- Reference techniques in your learning

❌ **You CANNOT:**
- Use in commercial projects
- Claim as your own work
- Redistribute or resell
- Remove attribution

See [LICENSE](LICENSE) for full terms.

---

## 💼 For Recruiters & Employers

This project demonstrates:
- ✅ Full-stack development expertise
- ✅ Laravel best practices
- ✅ Modern PHP development
- ✅ Complex database design
- ✅ Real-world application architecture
- ✅ Code quality and documentation
- ✅ Problem-solving abilities

**Questions about this project?** Feel free to contact me!

---

## 🌟 Acknowledgments

Built with:
- [Laravel](https://laravel.com)
- [Filament](https://filamentphp.com)
- [Livewire](https://livewire.laravel.com)
- [Tailwind CSS](https://tailwindcss.com)

---

**⭐ If you find this project interesting, please star it on GitHub!**

*Created with passion and attention to detail* ❤️


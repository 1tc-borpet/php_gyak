# ESEMÉNYKEZELŐ RENDSZER - PROGRAMLEÍRÁS

## 1. BEVEZETÉS

### 1.1 A program célja
Az Eseménykezelő Rendszer egy Laravel alapú webalkalmazás, amely lehetővé teszi események létrehozását, kezelését és a felhasználói regisztrációk nyomon követését. A rendszer kétféle felhasználói szintet támogat: adminisztrátorok és normál felhasználók.

### 1.2 Fő funkciók
- Felhasználói regisztráció és bejelentkezés
- Események teljes körű kezelése (CRUD műveletek)
- Felhasználók kezelése adminisztrátori jogosultsággal
- Eseményekre történő regisztráció
- RESTful API végpontok
- SSR (Server-Side Rendering) admin felület

### 1.3 Technológiai stack
- **Backend**: Laravel 11.x
- **Adatbázis**: MySQL
- **API**: Laravel Sanctum (token-alapú autentikáció)
- **Frontend**: Blade templates, Tailwind CSS, Bootstrap
- **Egyéb**: Faker (magyar nyelv támogatással)

---

## 2. ADATBÁZIS SZERKEZET

### 2.1 Users tábla
**Táblázat neve**: `users`

**Oszlopok**:
- `id` (bigint, primary key)
- `name` (string) - Felhasználó neve
- `email` (string, unique) - Email cím
- `password` (string) - Hash-elt jelszó
- `phone` (string, nullable) - Telefonszám
- `is_admin` (boolean, default: false) - Admin jogosultság
- `email_verified_at` (timestamp, nullable)
- `remember_token` (string)
- `deleted_at` (timestamp, nullable) - Soft delete
- `created_at`, `updated_at` (timestamps)

**Kapcsolatok**:
- Több regisztráció (`registrations` hasMany)
- Több esemény (`events` belongsToMany a `registrations` pivot táblán keresztül)

### 2.2 Events tábla
**Táblázat neve**: `events`

**Oszlopok**:
- `id` (bigint, primary key)
- `name` (string) - Esemény neve
- `description` (text, nullable) - Részletes leírás
- `date` (datetime) - Esemény dátuma és időpontja
- `location` (string) - Helyszín
- `max_attendees` (integer) - Maximális résztvevők száma
- `deleted_at` (timestamp, nullable) - Soft delete
- `created_at`, `updated_at` (timestamps)

**Kapcsolatok**:
- Több regisztráció (`registrations` hasMany)
- Több felhasználó (`users` belongsToMany a `registrations` pivot táblán keresztül)

### 2.3 Registrations tábla
**Táblázat neve**: `registrations`

**Oszlopok**:
- `id` (bigint, primary key)
- `user_id` (bigint, foreign key) - Felhasználó azonosító
- `event_id` (bigint, foreign key) - Esemény azonosító
- `status` (enum: 'Függőben', 'Elfogadva', 'Elutasítva', default: 'Függőben')
- `registered_at` (timestamp) - Regisztráció időpontja
- `deleted_at` (timestamp, nullable) - Soft delete
- `created_at`, `updated_at` (timestamps)

**Indexek és constraint-ek**:
- Unique index: `(user_id, event_id)` - Egy felhasználó csak egyszer regisztrálhat egy eseményre
- Foreign key: `user_id` → `users.id` (cascade on delete)
- Foreign key: `event_id` → `events.id` (cascade on delete)

### 2.4 Egyéb táblák
- `password_reset_tokens` - Jelszó visszaállítás
- `sessions` - Munkamenet kezelés
- `personal_access_tokens` - API token-ek (Sanctum)
- `cache`, `jobs` - Laravel rendszer táblák

---

## 3. MODELLEK ÉS KAPCSOLATOK

### 3.1 User Model
**Fájl**: `app/Models/User.php`

**Trait-ek**:
- `HasFactory` - Factory támogatás
- `Notifiable` - Értesítések
- `SoftDeletes` - Soft delete funkció
- `HasApiTokens` - Sanctum token kezelés

**Fillable mezők**:
```php
['name', 'email', 'password', 'phone', 'is_admin']
```

**Relációk**:
- `registrations()` - hasMany
- `events()` - belongsToMany (pivot: status, registered_at)

### 3.2 Event Model
**Fájl**: `app/Models/Event.php`

**Trait-ek**:
- `HasFactory`
- `SoftDeletes`

**Fillable mezők**:
```php
['name', 'description', 'date', 'location', 'max_attendees']
```

**Cast-ok**:
- `date` → datetime

**Relációk**:
- `registrations()` - hasMany
- `users()` - belongsToMany (pivot: status, registered_at)

### 3.3 Registration Model
**Fájl**: `app/Models/Registration.php`

**Trait-ek**:
- `HasFactory`
- `SoftDeletes`

**Fillable mezők**:
```php
['user_id', 'event_id', 'status', 'registered_at']
```

**Relációk**:
- `user()` - belongsTo
- `event()` - belongsTo

---

## 4. API VÉGPONTOK

### 4.1 Autentikáció (Public)
**Base URL**: `/api`

| Metódus | Végpont | Leírás |
|---------|---------|--------|
| GET | `/ping` | API elérhetőség teszt |
| POST | `/login` | Bejelentkezés (email, password) |
| POST | `/register` | Regisztráció (name, email, password, password_confirmation) |

**Válasz formátum (login)**:
```json
{
  "message": "Login successful",
  "user": {...},
  "access": {
    "token": "...",
    "token_type": "Bearer"
  }
}
```

### 4.2 Felhasználó végpontok (Auth required)
**Middleware**: `auth:sanctum`

| Metódus | Végpont | Leírás |
|---------|---------|--------|
| GET | `/me` | Aktuális felhasználó adatai |
| PUT | `/me` | Saját adatok frissítése |
| POST | `/logout` | Kijelentkezés |
| GET | `/users` | Összes felhasználó (admin) |
| GET | `/users/{id}` | Egy felhasználó adatai |
| POST | `/users` | Új felhasználó (admin) |
| PUT | `/users/{id}` | Felhasználó módosítása (admin) |
| DELETE | `/users/{id}` | Felhasználó törlése (admin) |

### 4.3 Esemény végpontok (Auth required)
| Metódus | Végpont | Leírás |
|---------|---------|--------|
| GET | `/events` | Események listája |
| GET | `/events/upcoming` | Jövőbeli események |
| GET | `/events/past` | Múltbeli események |
| GET | `/events/filter` | Szűrt események (query params) |
| POST | `/events` | Új esemény (admin) |
| PUT | `/events/{id}` | Esemény módosítása (admin) |
| DELETE | `/events/{id}` | Esemény törlése (admin) |

**Admin vs. User**:
- Admin: Minden eseményt lát
- User: Csak saját eseményeit látja (pivot adatokkal)

### 4.4 Regisztráció végpontok (Auth required)
| Metódus | Végpont | Leírás |
|---------|---------|--------|
| POST | `/events/{event}/register` | Regisztráció eseményre |
| DELETE | `/events/{event}/unregister` | Leiratkozás eseményről |
| DELETE | `/events/{event}/users/{user}` | Felhasználó eltávolítása (admin) |

---

## 5. WEB ÚTVONALAK (SSR)

### 5.1 Public útvonalak
| Útvonal | Controller/Closure | Leírás |
|---------|-------------------|--------|
| `/` | Closure | Üdvözlő oldal |
| `/register` | RegisteredUserController | Regisztrációs űrlap |
| `/login` | AuthenticatedSessionController | Bejelentkezési űrlap |

### 5.2 Autentikált útvonalak
**Middleware**: `auth`

| Útvonal | Controller | Leírás |
|---------|-----------|--------|
| `/dashboard` | Redirect | Átirányítás admin/events-re |
| `/profile` | ProfileController | Profil szerkesztése |

### 5.3 Admin útvonalak
**Middleware**: `auth, admin`
**Prefix**: `/admin`

#### Események
| Útvonal | Metódus | Controller | Leírás |
|---------|---------|-----------|--------|
| `/admin/events` | GET | EventController@index | Lista |
| `/admin/events/create` | GET | EventController@create | Létrehozó űrlap |
| `/admin/events` | POST | EventController@store | Mentés |
| `/admin/events/{event}/edit` | GET | EventController@edit | Szerkesztő űrlap |
| `/admin/events/{event}` | PUT | EventController@update | Frissítés |
| `/admin/events/{event}` | DELETE | EventController@destroy | Törlés |

#### Felhasználók
| Útvonal | Metódus | Controller | Leírás |
|---------|---------|-----------|--------|
| `/admin/users` | GET | UserController@index | Lista |
| `/admin/users/create` | GET | UserController@create | Létrehozó űrlap |
| `/admin/users` | POST | UserController@store | Mentés |
| `/admin/users/{user}/edit` | GET | UserController@edit | Szerkesztő űrlap |
| `/admin/users/{user}` | PUT | UserController@update | Frissítés |
| `/admin/users/{user}` | DELETE | UserController@destroy | Törlés |

---

## 6. MIDDLEWARE

### 6.1 AdminController Middleware
**Fájl**: `app/Http/Middleware/AdminController.php`

**Funkció**: Admin jogosultság ellenőrzése

**Működés**:
1. Ellenőrzi, hogy a felhasználó be van-e jelentkezve
2. Ellenőrzi az `is_admin` mezőt
3. Ha nem admin: `403 - Nem megfelelő jogosultság` hiba

**Használat**:
```php
Route::middleware(['auth', 'admin'])->group(function() {
    // Admin útvonalak
});
```

### 6.2 Egyéb middleware-ek
- `auth` - Bejelentkezés ellenőrzés
- `auth:sanctum` - API token validálás
- `verified` - Email megerősítés
- `throttle` - Rate limiting

---

## 7. CONTROLLEREK

### 7.1 Admin\EventController
**Fájl**: `app/Http/Controllers/Admin/EventController.php`

**Metódusok**:
- `index()` - Események listája
- `create()` - Létrehozó űrlap megjelenítése
- `store(Request)` - Új esemény mentése
- `edit(Event)` - Szerkesztő űrlap megjelenítése
- `update(Request, Event)` - Esemény frissítése
- `destroy(Event)` - Esemény törlése

**Validációs szabályok** (store/update):
```php
[
    'name' => 'required|string|max:255',
    'date' => 'required|date',
    'location' => 'required|string',
    'description' => 'nullable|string',
    'max_attendees' => 'nullable|integer|min:0',
]
```

### 7.2 Admin\UserController
**Fájl**: `app/Http/Controllers/Admin/UserController.php`

**Metódusok**:
- `index()` - Felhasználók listája
- `create()` - Létrehozó űrlap
- `store(Request)` - Új felhasználó mentése
- `edit(User)` - Szerkesztő űrlap
- `update(Request, User)` - Felhasználó frissítése
- `destroy(User)` - Felhasználó törlése

**Validációs szabályok** (store):
```php
[
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|string|min:6|confirmed',
    'phone' => 'nullable|string|max:20',
    'is_admin' => 'nullable|boolean',
]
```

**Speciális funkciók**:
- Jelszó hash-elés automatikus
- Saját felhasználó törlésének megakadályozása
- Jelszó módosítás opcionális szerkesztésnél

### 7.3 Api\EventController
**Fájl**: `app/Http/Controllers/Api/EventController.php`

**Metódusok**:
- `index(Request)` - Admin: minden esemény, User: saját események
- `upcoming(Request)` - Jövőbeli események
- `past(Request)` - Múltbeli események
- `filter(Request)` - Szűrés (status, from, to)
- `store(Request)` - Új esemény (csak admin)
- `update(Request, $id)` - Esemény frissítése (csak admin)
- `destroy(Request, $id)` - Esemény törlése (csak admin)
- `show($id)` - Egy esemény részletei

**Helper metódus**:
```php
checkAdmin(Request $request) - Admin jogosultság ellenőrzés
```

### 7.4 Api\AuthController
**Fájl**: `app/Http/Controllers/Api/AuthController.php`

**Metódusok**:
- `login(Request)` - Bejelentkezés, token generálás
- `register(Request)` - Regisztráció
- `logout(Request)` - Kijelentkezés, token törlés

### 7.5 Api\UserController
**Metódusok**:
- `me(Request)` - Aktuális felhasználó adatai
- `updateMe(Request)` - Saját adatok frissítése
- `index()` - Összes felhasználó
- `show($id)` - Egy felhasználó
- `store(Request)` - Új felhasználó
- `update(Request, $id)` - Felhasználó frissítése
- `destroy($id)` - Felhasználó törlése

---

## 8. BLADE VIEW-K

### 8.1 Admin események
**Könyvtár**: `resources/views/admin/events/`

**Fájlok**:
- `index.blade.php` - Események táblázata
  - Bootstrap táblázat
  - Szerkesztés/törlés gombok adminoknak
  - Sikerüzenetek megjelenítése
  
- `create.blade.php` - Létrehozó űrlap
  - Mezők: name, date, location, description, max_attendees
  - Validációs hibaüzenetek
  
- `edit.blade.php` - Szerkesztő űrlap
  - Előre kitöltött mezők
  - PUT metódus

### 8.2 Admin felhasználók
**Könyvtár**: `resources/views/admin/users/`

**Fájlok**:
- `index.blade.php` - Felhasználók táblázata
  - Admin badge megjelenítés
  - Saját törlés védelem
  
- `create.blade.php` - Létrehozó űrlap
  - Mezők: name, email, password, password_confirmation, phone, is_admin
  - Jelszó megerősítés
  
- `edit.blade.php` - Szerkesztő űrlap
  - Jelszó módosítás opcionális
  - Admin jogosultság kapcsoló

### 8.3 Dashboard
**Fájl**: `resources/views/dashboard.blade.php`

- Tailwind CSS táblázat
- Események listája
- Dátum formázás

### 8.4 Layout
- `app-layout` - Fő layout
- Bootstrap és Tailwind CSS

---

## 9. SEEDEREK ÉS FACTORY-K

### 9.1 UserSeeder
**Fájl**: `database/seeders/UserSeeder.php`

**Létrehozott felhasználók**:
1. **Admin** - email: admin@events.hu, jelszó: admin123, is_admin: true
2. **Test** - email: test@events.hu, jelszó: test123
3. **10 random** felhasználó magyar nevekkel és email címekkel

**Factory használat**: UserFactory magyar Faker-rel

### 9.2 EventSeeder
**Fájl**: `database/seeders/EventSeeder.php`

**Fix események**:
1. Tech Conference 2024 - Budapest, BME, 30 nap múlva
2. Marketing Workshop - Online, 15 nap múlva
3. Webfejlesztés Alapjai - Debrecen, 10 napja (múltbeli)

### 9.3 RegistrationSeeder
**Fájl**: `database/seeders/RegistrationSeeder.php`

**Fix regisztrációk**: 4 db különböző státuszokkal
**Random regisztrációk**: Minden felhasználónak 1-3 véletlenszerű esemény

**Státuszok**:
- Függőben
- Elfogadva
- Elutasítva

### 9.4 Factory-k
**UserFactory**:
- Magyar nevek (faker hu_HU)
- @events.hu email domain
- Magyar telefonszámok (+36)

**EventFactory**:
- 10 eseménytípus
- Véletlenszerű helyszínek (Budapest, Debrecen, Pécs, stb.)
- Random dátumok (múlt/jövő)
- 20-200 fő között max_attendees

**RegistrationFactory**:
- User és Event kapcsolás
- Random státusz
- Aktuális időbélyeg

---

## 10. TELEPÍTÉS ÉS KONFIGURÁLÁS

### 10.1 Követelmények
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js és NPM (frontend asset-ekhez)

### 10.2 Telepítési lépések

1. **Projekt klónozása**:
```bash
git clone <repository-url>
cd eventRegistration
```

2. **Composer csomagok telepítése**:
```bash
composer install
```

3. **.env fájl konfigurálása**:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventRegistration
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=Europe/Budapest
```

4. **Alkalmazás kulcs generálása**:
```bash
php artisan key:generate
```

5. **Adatbázis migrálása és seed-elése**:
```bash
php artisan migrate:fresh --seed
```

6. **Sanctum beállítása** (ha még nincs):
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

7. **Szerver indítása**:
```bash
php artisan serve
```

### 10.3 Alapértelmezett bejelentkezési adatok
**Admin**:
- Email: admin@events.hu
- Jelszó: admin123

**Test felhasználó**:
- Email: test@events.hu
- Jelszó: test123

---

## 11. API TESZTELÉS

### 11.1 Postman Collection
**Fájl**: `postman_collection.json`

**Mappák**:
1. **Auth** - Login, Register, Logout, Ping
2. **User** - Felhasználó műveletek
3. **Events** - Esemény műveletek
4. **Registration** - Regisztráció műveletek

**Environment változók**:
- `base_url` - http://localhost:8000/api
- `token` - Automatikusan beállítva login után

### 11.2 Postman import
1. Postman megnyitása
2. File → Import
3. `postman_collection.json` kiválasztása
4. Login request futtatása (token automatikusan mentődik)

---

## 12. BIZTONSÁGI FUNKCIÓK

### 12.1 Autentikáció
- **Web**: Session-alapú (Laravel Breeze)
- **API**: Token-alapú (Laravel Sanctum)
- Jelszavak Bcrypt hash-eléssel

### 12.2 Autorizáció
- Admin middleware védi az admin útvonalakat
- 403 hiba nem megfelelő jogosultság esetén
- API végpontok is ellenőrzik az admin státuszt

### 12.3 Validáció
- Server-side validáció minden form-ban
- Email egyediség ellenőrzés
- Jelszó minimum hossz és megerősítés
- Unique constraint a registrations táblán

### 12.4 Soft Delete
- Minden model soft delete-et használ
- Adatok nem törlődnek véglegesen
- Visszaállíthatóság biztosított

### 12.5 CSRF védelem
- Minden POST, PUT, DELETE kérés CSRF token-nel védett
- Blade template-ekben @csrf direktíva

---

## 13. HIBAKEZELÉS

### 13.1 API hibák
- Validációs hiba: 422 Unprocessable Entity
- Nincs jogosultság: 403 Forbidden
- Nincs találat: 404 Not Found
- Szerver hiba: 500 Internal Server Error

### 13.2 Web hibák
- Validációs hibák megjelenítése az űrlapoknál
- Session flash üzenetek (success/error)
- 403 oldal admin védett tartalmakhoz

---

## 14. JÖVŐBELI FEJLESZTÉSI LEHETŐSÉGEK

1. **Email értesítések**
   - Esemény létrehozásról
   - Regisztráció státusz változásról
   - Esemény közeledtéről

2. **Frontend SPA**
   - Vue.js vagy React frontend
   - Real-time frissítések

3. **Fájl feltöltés**
   - Esemény képek
   - Profilképek

4. **Jelentések**
   - Esemény statisztikák
   - Résztvevői listák export

5. **Keresés és szűrés**
   - Fejlettebb keresési opciók
   - Kategóriák

6. **QR kód**
   - Beléptetéshez
   - Gyors regisztrációhoz

7. **Többnyelvűség**
   - Magyar és angol interface

---

## 15. VERZIÓINFORMÁCIÓK

**Projekt verzió**: 1.0.0
**Laravel verzió**: 11.x
**PHP verzió**: 8.2+
**Létrehozás dátuma**: 2026. január
**Utolsó frissítés**: 2026. január 26.

---

## 16. KAPCSOLAT ÉS TÁMOGATÁS

**Dokumentáció helye**: `docs/`
**API dokumentáció**: Postman Collection
**Fejlesztői jegyzetek**: `docs/eventRegistration.txt`

---

*Ez a dokumentum a teljes Eseménykezelő Rendszer programleírását tartalmazza. A rendszer használatához kérjük, kövesse a telepítési útmutatót, és használja a mellékelt Postman collection-t az API teszteléséhez.*

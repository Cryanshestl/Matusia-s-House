# Matusia's House — restaurant menu web application

A PHP + MySQL web application that renders a restaurant menu from a relational
database, with session-based login and a separate administrator role.
University team project, 3 people.

## My contribution

- **Database schema** — designed the relational structure (`dish`, `dish_types`,
  `user`), including the dish-to-category relation and the `is_vegan` flag.
- **Data** — populated the database with 56 dishes across 7 categories
  (names, descriptions, prices, vegetarian flags).
- **Data access layer** — co-wrote the query functions (`getName`, `getPrice`,
  `isVegan`, `getDishType`, `getDishTypeName`, `countElements`) together with a
  teammate.
- **Front page** — built the category-driven menu rendering together with the team.

## Stack

PHP (PDO), MySQL, HTML, CSS.

## Implementation notes

- All SQL runs through **PDO prepared statements** with bound parameters, which
  protects against SQL injection.
- Authentication is session-based; `logout()` clears `$_SESSION`, expires the
  session cookie and calls `session_destroy()`.
- `isAdmin()` checks `user_type_id`, and admin-only controls are rendered only
  for that role.

## Known limitations

Documented honestly, because I would build this differently now:

1. **Passwords are stored in plain text.** The login query compares the password
   directly. It should be `password_hash()` on registration and
   `password_verify()` on login.
2. **N+1 queries.** The menu page calls `getName()`, `getDesc()`, `getPrice()`,
   `isVegan()` and `getDishType()` once per dish — roughly 280 queries to render
   56 dishes. A single `JOIN` between `dish` and `dish_types` would replace all
   of them.
3. Dish ids and the category count are hard-coded in the rendering loop
   (`$d <= 56`, `$t <= 7`) instead of being read from the database.

## How to run

1. Import the database schema and data into MySQL.
2. `cp api/config.example.php api/config.php` and fill in your credentials.
3. Serve the folder with PHP:

```
php -S localhost:8000
```

Then open `http://localhost:8000/main-front.php`.

## Authors

Team of 3 — see "My contribution" above for the split.

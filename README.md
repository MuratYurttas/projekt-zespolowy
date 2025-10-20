# Product CRUD (PHP + MySQL)

### Jak uruchomić:
1. Skopiuj projekt do folderu `htdocs` (XAMPP).
2. Uruchom Apache + MySQL.
3. W phpMyAdmin zaimportuj plik `db/create_table.sql`.
4. Wejdź w przeglądarce:  
   `http://localhost/projekt-CRUD-murat-yurttas/frontend/`
5. Aplikacja pozwala:
   - listować produkty,
   - dodawać nowe,
   - edytować istniejące,
   - usuwać.

### API endpoints:
- `GET /api/products.php` – lista produktów  
- `GET /api/products.php?id=1` – produkt po ID  
- `POST /api/products.php` – dodaj (JSON body)  
- `PUT /api/products.php?id=1` – edytuj  
- `DELETE /api/products.php?id=1` – usuń

# DevMasters

Portal społecznościowy dla programistów. Aplikacja korzysta z PHP, MySQLi, MariaDB, HTML, CSS i lokalnej kopii jQuery. Nie wymaga instalacji zależności przez npm ani Composer.

## Uruchomienie lokalne

1. W XAMPP uruchom Apache i moduł MySQL (MariaDB). Potrzebujesz PHP 8.1 lub nowszego, MySQLi z mysqlnd oraz MariaDB 10.4 lub nowszej.
2. Jeśli masz wcześniejszą bazę, wyeksportuj kopię w phpMyAdmin. Zaimportuj aktualny plik `DevM.sql`. Obsługuje nową instalację i aktualizację dotychczasowej bazy `devm`. Dodaje kolumnę bio i brakujące tabele. Nie usuwa starych kont ani ogłoszeń.
3. Umieść cały katalog `DevMasters` w `htdocs`. Przy aktualizacji zastąp również stare skrypty PHP. Sprawdź ustawienia w `dbconfig.php`. Domyślnie używany jest localhost, port 3306, użytkownik root bez hasła i baza devm. Konfigurację można nadpisać zmiennymi DM_HOST, DM_PORT, DM_USER, DM_PASSWORD i DM_DATABASE.
4. Otwórz http://localhost/DevMasters/ i zarejestruj konto. Nowe konta mają rangę użytkownika. Instalacja nie zawiera kont z publicznymi hasłami.
5. Na nowej bazie, po sprawdzeniu identyfikatora własnego konta w tabeli users, uruchom w phpMyAdmin poniższe polecenie. Zastąp 123 swoim ID i wpisz własny login. Odśwież stronę.

```sql
UPDATE devm.users SET ranga = 4, status_zgloszenia = 2
WHERE id = 123 AND login = 'twoj_login';
```

Przy migracji starszych kont pierwsze poprawne logowanie aktualizuje format skrótu hasła. Przed udostępnieniem aplikacji zmień znane hasła testowe w profilu, sprawdź konta uprzywilejowane i usuń zbędne dane demonstracyjne. Na serwerze publicznym skonfiguruj HTTPS, osobne konto bazy z ograniczonymi uprawnieniami i ograniczenia liczby prób logowania. Domyślna konfiguracja służy wyłącznie do pracy lokalnej.

## Korzystanie z portalu

- **Tablica** pozwala czytać i publikować posty, komentować, dodawać polubienia i wyszukiwać wpisy. Kliknięcie loginu otwiera profil.
- **Społeczność** pozwala odszukać użytkownika i rozpocząć rozmowę. Na profilu można rozpocząć lub zakończyć obserwowanie. Własny profil umożliwia edycję opisu i zmianę hasła.
- **Wiadomości** pokazują prywatne rozmowy. Aktywna rozmowa odświeża się co około cztery sekundy. Enter wysyła wiadomość, Shift+Enter dodaje wiersz.
- **Moje prośby** zawierają własne zadania i formularz wniosku o rangę dewelopera. Zamknięte zadania można ponownie otworzyć.
- **Zlecenia** od rangi 2 pokazują otwarte prośby pozostałych osób. Kontakt odbywa się w wiadomościach. Portal nie pośredniczy w płatnościach.
- **Zgłoszenia** oraz **Użytkownicy** są dostępne od rangi 3. Usunięcie konta o niższej randze usuwa również jego treści i korespondencję. Decyzję trzeba potwierdzić.

## Pliki i weryfikacja

`index.php` inicjuje sesję i wybiera widok z zamkniętej listy. Plik `actions.php` sprawdza token i obsługuje formularze wraz ze skryptami poszczególnych operacji. `views.php` zawiera wspólne elementy widoków. Pliki `home.php`, `profil.php`, `prosby.php`, `chat.php` i `users.php` odpowiadają za poszczególne części portalu.

Do próby użyj trzech oddzielnych sesji przeglądarki. Opublikuj prośbę z pierwszego konta, z drugiego złóż wniosek, a z trzeciego jako administrator zatwierdź go. Odśwież drugi widok, otwórz zlecenie i napisz do autora. Sprawdź, czy administrator nie widzi tej rozmowy, a po zamknięciu prośby przez autora ogłoszenie znika z otwartych zleceń.

## Opcjonalne konta demonstracyjne

Wyłącznie w lokalnej instalacji testowej po imporcie `DevM.sql` zaimportuj w phpMyAdmin plik `Konta-testowe.sql` z katalogu głównego projektu. Nie umieszczaj plików SQL w katalogu serwera WWW. Podstawowa instalacja pozostaje bez kont demonstracyjnych.

| Login | Hasło początkowe | Ranga |
| --- | --- | --- |
| user | user | Użytkownik |
| dev | dev | Developer |
| mod | mod | Moderator |
| admin | admin | Administrator |

Import nie zmienia haseł ani uprawnień istniejących loginów. Konta mają publicznie znane hasła. Nie importuj ich w publicznej instancji. Użytkownik bez wniosku może wybrać na tablicy „Zostań developerem” i przejść do formularza. Wyślij zgłoszenie jako user, rozpatrz je jako mod w oddzielnej sesji i odśwież tablicę użytkownika.

## Pliki i kod

Przed aktualizacją wykonaj kopię bazy i zaimportuj `DevM.sql` przed otwarciem nowej wersji. Migracja tworzy tabelę `attachments`, rozszerza `posts`, `messages` i `users`. Wymagane jest ponowne logowanie. Kopia bazy zawiera też prywatne pliki, więc chroń ją tak samo jak treść rozmów.

- W poście lub wiadomości wybierz **Dodaj pliki**. Można zaznaczyć do trzech plików po 2 MiB. Obrazy JPG, PNG, GIF i WebP do 25 megapikseli mają podgląd. Można też pobrać PDF, ZIP oraz pliki tekstowe UTF-8, np. TXT, CSV, MD, JSON, SQL, JS, PHP i PY. Pełna lista rozszerzeń jest w `attachments.php`. Pliki nie są skanowane antywirusem. Otwieraj pobrane materiały tylko z zaufanego źródła.
- W PHP włącz przesyłanie plików. Aby wykorzystać pełne limity, ustaw co najmniej `upload_max_filesize=2M`, `post_max_size=8M` i `max_file_uploads=3`, a w MariaDB `max_allowed_packet` co najmniej 4M. Po zmianie konfiguracji uruchom ponownie odpowiednią usługę.
- Wybierz **Kod**, wskaż język i wklej do 12 000 znaków. Enter w edytorze kodu dodaje wiersz. Przycisk **Kopiuj** korzysta ze schowka lub zaznacza kod do ręcznego skopiowania. Możesz wysłać sam kod lub sam plik. W edycji posta można usunąć załącznik, zmienić kod albo dodać pliki w ramach wspólnego limitu.
- Pliki posta są publiczne. Pliki wiadomości pobierają wyłącznie uczestnicy rozmowy. Załączniki są przechowywane w bazie i usuwane razem z wpisem. Do pobierania służy wyłącznie kontroler PHP.

## Blokada i usuwanie

W zakładce **Użytkownicy** wybierz **Zablokuj** lub **Odblokuj** przy koncie o niższej randze. Moderator zarządza użytkownikami i developerami, administrator również moderatorami. Blokada zachowuje profil i aktywność. Trwające sesje tracą dostęp przy następnym żądaniu, także po późniejszym odblokowaniu. Wymagane jest nowe logowanie.

**Usuń konto** trwale usuwa konto, jego posty wraz z dyskusjami, komentarze, polubienia, obserwacje, zgłoszenia i prośby oraz całą korespondencję z tym kontem po obu stronach, włącznie z plikami. Na potrzeby prób usuwania używaj wyłącznie danych demonstracyjnych.

## Ikony i motyw

Interfejs wykorzystuje [Lucide](https://lucide.dev/) z pakietu `lucide-static` 0.468.0 (ISC, części pochodzące z Feather na licencji MIT). Wybrane symbole SVG zapisano w `DevMasters/images/lucide/icons.svg`. Plik `LICENSE.txt` w tym samym katalogu zawiera informacje o autorach i licencjach. Funkcja `icon()` w `views.php` przypisuje nazwom widoków właściwe symbole. Ikony działają lokalnie, bez CDN i instalowania pakietów.

Przy aktualizacji skopiuj również katalog `images` z podkatalogiem `lucide`. Kolory akcentów są zdefiniowane w `css/style.css`, a wygląd formularzy logowania i rejestracji w `css/login.css`.

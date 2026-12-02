# FIBERLAN SC · Status projektu

## Aktualizacja według www2 · 4.16.0

Obie wersje językowe dostały zdjęcie Fujikury FSM‑90R w hero i tekst o 20 latach doświadczenia. Sekcja MPO/MTP i Ribbon jest druga na stronie usług. Zaktualizowano układ danych kontaktowych i cele odnośników w stopce. Frankfurt i Bordeaux mają neutralne pola na fotografie. Zdjęcia ze statków są przypisane do realizacji morskich.

Paczka importu zawiera 22 fotografie z alternatywnymi opisami PL/EN. Instrukcja aktualizacji znajduje się w [Edycji witryny](docs/EDYCJA.md).

## Nawigacja mobilna i animacje · 4.10.0

Menu PL/EN wysuwa się od prawej krawędzi. Podświetlone tło wskazuje bieżącą podstronę. Panel korzysta z logo, odnośników i telefonu ustawionych w WordPressie. Zamyka się przyciskiem, dotknięciem przyciemnionego tła lub klawiszem Escape. Po zamknięciu fokus wraca do przycisku Menu.

Pierwszy ekran jest widoczny od razu. Podczas przewijania kolejne sekcje i karty pojawiają się w ciągu 800 ms, z przesunięciem o 28 px. Sąsiednie karty startują w odstępach 110 ms. Ten sam efekt obejmuje wyniki filtrowania realizacji. Licznik lat odczytuje wartość z bloku Gutenberga. Systemowe ograniczenie ruchu wyłącza przesuwanie panelu, odsłanianie sekcji i odliczanie. Parametry ruchu pochodzą z [publicznego kodu Industry Blocks](https://github.com/colorlibhq/industry-blocks/tree/de6bf2f7c653d298fc856abf61403900f152c672).

Zmiany zawiera motyw bazowy `fiberlan` w wersji 4.10.0. Na istniejącej instalacji wystarczy zaktualizować ten motyw. Na kopii z treścią klienta sprawdzono 22 adresy PL/EN przy szerokościach 390 i 1440 px. Testy panelu objęły dotyk, nawigację klawiaturą, telefon w poziomie i przejście na angielski odpowiednik bieżącej podstrony.

## Porównanie z bazą klienta · 4.9.1

Porównano 22 opublikowane strony polskie i angielskie z eksportu bazy z 21 listopada. W angielskiej wersji uzupełniono opis założycieli i serwisu 24/7, zakresy usług, wyposażenie oraz liczby urządzeń. Na obu stronach usług odnośniki do pomiarów, szaf RACK, instalacji Ribbon i sieci miedzianych prowadzą do właściwych sekcji. W obu wersjach strony głównej karty doświadczenia prowadzą do odpowiednich realizacji. Zachowano konfigurację bloku recenzji Google. W bazie były logo FIBERLAN i trzy zdjęcia sprzętu. Operatorów przedstawiono za pomocą edytowalnych oznaczeń tekstowych.

Aktualizację sprawdzono na lokalnym WordPressie z publiczną treścią z eksportu. Testy objęły 22 adresy przy szerokościach 390 i 1440 px, walidację natywnych bloków Gutenberga, działanie filtrów oraz docelowe sekcje odnośników w PL i EN.

## Podgląd PL/EN · 4.9.0

Strona główna używa neutralnych pól na fotografie spawania, sieci miedzianych oraz trzech realizacji międzynarodowych. W sekcji „O nas” fotografia i blok tekstowy zajmują jeden wiersz na komputerze. Sekcja testerów Fluke pokazuje oba urządzenia w proporcjach oryginału.

W Realizacjach umieszczono nazwy T-Mobile, Orange i Plus zgodnie z opisem prac podwykonawczych dostarczonym przez klienta. Galeria zbiorcza ma sześć miejsc, a każda realizacja trzy dodatkowe pola. Filtry pobierają karty przez AJAX, aktualizują adres i obsługują powrót w historii. Treść pojawia się w krótkiej sekwencji od załadowania strony. Oznaczenia operatorów mają własną animację przy przewijaniu. Oba efekty respektują ustawienie ograniczonego ruchu.

## Menu mobilne · 4.8.0

Na telefonie i tablecie jasny panel prezentuje wyśrodkowaną listę podstron w kroju Britannic. Aktywny odnośnik ma kolor kobaltowy i pomarańczowe podkreślenie. Panel korzysta z menu, logo oraz numeru biura ustawionych w WordPressie. Przełącznik PL/EN otwiera odpowiednik bieżącej podstrony. [Nagranie menu z WordPressa](docs/menu-mobilne-4.8.mp4)

## Animacje przewijania · 4.7.0

Podczas przewijania sekcje wchodzą od dołu, karty pojawiają się kolejno, a fotografie stopniowo odsłaniają kadr. Ustawienie ograniczonego ruchu pokazuje treść od razu. [Nagranie z mobilnego WordPressa](docs/menu-i-przewijanie-4.7.mp4)

## Wariant podglądowy z fotografiami

Gałąź `preview/szata-fotograficzna` bazuje na `c6e5194`. Motyw korzysta z bieżących bloków PL/EN i ustawień widżetu opinii w danej instalacji WordPressa. W hero wyświetla oryginalny plik Fujikury FSM-62S. Na blacie widać spawarkę, obcinarkę, uchwyt i butelkę. Ich położenie, proporcje i cienie pochodzą z tego samego zdjęcia. Fotografie obiektów w kartach są ilustracyjne. Źródła znajdują się w [wykazie materiałów](theme/fiberlan/assets/MATERIALY.md).

Za obcinarką widać rozmyty zwój żółtego przewodu. Jest dekoracją tła wykonaną w CSS. [Podgląd strony głównej, usług, realizacji i kontaktu](docs/podglad-4.6.webp) pochodzi z lokalnego WordPressa.

Wersję można ocenić na kopii WordPressa z aktualnymi treściami klienta. W karcie spawania i w zapisanych blokach odwołujących się do wycofanego zdjęcia świecących włókien motyw wyświetla rysunek techniczny. Własne zdjęcia z biblioteki mediów zachowują pierwszeństwo.

## Edycja strony głównej z panelu bocznego · 4.5.2

W **Wygląd → Dostosuj** sekcje **Strona główna · PL** i **Strona główna · EN** udostępniają pola nadtytułu, nagłówka, opisu, przycisków, zdjęcia i ALT. Podgląd pokazuje wybrany język. Publikacja zapisuje zmiany w dotychczasowych blokach strony.

## Sprzęt i nawigacja mobilna · 4.5.1

Porównano ponownie przesłany `www1.docx` z plikiem użytym w etapie 4H. Treści dokumentu są widoczne na stronach O nas, Usługi, Sprzęt i Realizacje w PL i EN. Format numeru w części wspólnej to **+48 66 22 11 200**. W katalogu uzupełniono nazwy Fujikura FSM-62S, VIAVI SmartClass Fiber MPOLx i Fluke Networks DSX-5000. Fotografia Fluke pokazuje platformę Versiv 2 z widocznym ekranem FiberInspector Pro.

Menu mobilne ma szersze pola dotykowe i animację wejścia. Na zdjęciu głównym etykieta Fujikura pojawia się po najechaniu lub ustawieniu fokusu. Kliknięcie, dotyk albo Enter otwiera opis w oknie dialogowym.

## Opinie z Google i wygląd strony głównej · 4.5.0

Sekcja opinii PL i EN zawiera odnośnik do Map Google i grupę Gutenberga na blok lub shortcode wybranej wtyczki. Aktualizacja zastępuje domyślną wersję wcześniejszego banera. Karty i odnośniki mają dopasowane stany najechania i fokusu, a PL/EN ma osobne wyróżnienie aktywnego języka. Animacja pojedynczego wejścia fotografii działa z zachowaniem maski i respektuje ustawienie ograniczonego ruchu.

## Korekta strony głównej · 4.4.1

W wersjach PL i EN wyśrodkowano samą spawarkę w głównym kadrze. Zdjęcie ma opis ALT i pusty podpis. W tle pozostała delikatna siatka o większych oczkach. Usunięto trzy ozdobne kreski zaznaczone na zrzucie klienta. W Chromium sprawdzono oba języki przy 320, 390, 768, 1024 i 1440 px.

## 4H · Treści klienta, kompozycja strony i odbiór

**20 listopada 2026 r. · FIBERLAN 4.4.0.** Treści z `www1.docx` są na czterech podstronach w każdym języku. Dla aktualizowanych witryn dodano osiem wzorców z edytowalnymi blokami. Zdjęcie sprzętu w sekcji głównej korzysta z maski konturowej. Po pasku doświadczenia następują usługi i realizacje, a nazwy projektów prowadzą do opisów w wybranym języku.

W lokalnym WordPressie sprawdzono 22 adresy, edycję stron i części witryny, 44 skany dostępności, dostarczenie obu formularzy do Mailpit oraz instalację z gotowych paczek. Pomiary Lighthouse dały 98–100 za wydajność i CLS 0. Odbiór obejmuje pracę na gałęzi `feature/fiberlan-gutenberg-premium`.

[Wyniki testów 4H i zakres kontroli produkcyjnej](docs/ODBIOR-4H.md)

## 4E–4G · Stopka prawna, SEO i paczki produkcyjne

**19 listopada 2026 · FIBERLAN 4.3.0, WordPress 7.1.5.**

- Główna stopka PL i EN zawiera edytowalną grupę **Regulacje prawne** z dwiema politykami oraz ustawieniami CookieYes. Po zapisie zmian w Edytorze witryny obie wersje wyświetliły zmieniony nagłówek, etykietę zgód i podpis. Stopki zapisane wcześniej jako własne części szablonu można przenieść na nowy układ według instrukcji aktualizacji.
- Sprawdzono 22 adresy, hierarchię H1–H3, canonical, hreflang, pojedyncze grafy Schema.org i mapy witryny z Rank Math 1.0.282. LiteSpeed Cache 7.9.3 zwrócił publiczne dyrektywy dla stron treści i wyłączenie cache dla formularzy. CookieYes 3.2.7 oraz ręczny Site ID nie generują dwóch skryptów.
- Formularze PL i EN zachowały UTM, GCLID, GBRAID i WBRAID. Wysyłki kontrolne dotarły do Mailpit. Każde potwierdzenie mogło uruchomić jedno zdarzenie konwersji po zgodzie. Test nie zawierał identyfikatorów kont pomiarowych klienta.
- Sześć lokalnych pomiarów Lighthouse po zmianie uzyskało wynik wydajności 98–100, TBT 0 ms i CLS 0. Na mobilnych Usługach wynik zmienił się z 100 do 99, a LCP z 1,88 s do 1,96 s. Dane z hostingu i rzeczywiste zgody pozostają do sprawdzenia przed publikacją.
- Z zawartości trzech ZIP-ów uruchomiono świeży WordPress z 22 stronami i czterema oryginalnymi plikami w bibliotece. Porównano zdjęcia, logo i Britannic z archiwum klienta. Paczka motywu obejmuje też licencję Manrope.

[Instrukcja wdrożenia](docs/HOSTING.md) · [SEO, kampanie i pomiary](docs/SEO-KAMPANIE-WYDAJNOSC.md)

## 4D · Dopracowanie animacji i nawigacji

**19 listopada 2026 · Motyw FIBERLAN 4.2.1.**

- Zachowano rozwiązania 4D i 4E z commita `50e8cab`. W repozytorium i dostępnych materiałach nie znaleziono osobnych kryteriów 4F, 4G ani 4H.
- Treści wchodzą w 800 ms, zdjęcia w 900 ms, a kolejne karty mają opóźnienia 70 i 140 ms. Animacja rozpoczyna się poza widocznym obszarem, a treści widoczne przy otwarciu strony pozostają stabilne. Efekty respektują ustawienie ograniczonego ruchu.
- Strzałka powrotu działa niezależnie od stopki. Wcześniej zapisany blok powrotu pozostaje dostępny w edytorze, a na stronie widoczna jest jedna pływająca strzałka. Przy końcu strony strzałka nie zasłania linku autora.
- Sprawdzono sześć stron w PL i EN na szerokościach 320–1440 px. Testy objęły czas animacji, redukcję ruchu, pasek WordPressa, menu mobilne, powrót dotykiem i klawiaturą, działanie bez JavaScriptu oraz walidację obu stopek w Gutenbergu.

Dostęp do publicznego portfolio z tego środowiska zwrócił HTTP 403. Czas i charakter animacji oparto na opisie 4D.

[Testy w przeglądarce](tests/stage_four_smoke.py) · [Edycja stopki](docs/EDYCJA.md)

## 4D–4E · Nawigacja, animacje i stopka PL/EN

**19 listopada 2026 · FIBERLAN 4.2.0, WordPress 7.1.5.**

- Lekkie animacje uruchamiają się raz przy wejściu sekcji w obszar przewijania. Wybrane karty pojawiają się w krótkiej sekwencji, a zdjęcia i opisy wchodzą osobno. Treść jest dostępna bez JavaScriptu i przy ograniczonym ruchu. Moduł doświadczenia i Ribbon ma linię czasu oraz rozwijany panel.
- Sticky header zachowuje wysokość przy przewijaniu, uwzględnia pasek administracyjny i wyróżnia także sekcję nadrzędną realizacji. Menu mobilne zachowuje pozycję przewijania po zamknięciu. Po 600 px pojawia się strzałka przewijania do góry, obsługiwana klawiaturą i dotykiem. Podczas widocznego banera zgód strzałka znika, a przy małym przycisku CookieYes po prawej przesuwa się wyżej.
- Obie stopki mają osobne edytowalne listy stron, usług, odnośników formalnych i podpis autora. Telefon, e-mail i adres pochodzą ze współdzielonego wzorca. Informacja o prawach autorskich aktualizuje końcowy rok według strefy czasowej witryny. Potwierdzono zakres dat przy symulacji 2027 i 2032.
- Testy Chromium objęły sześć stron w każdym języku przy szerokościach 320–1440 px, dwa ustawienia ruchu, pasek WordPressa i edycję obu stopek w Edytorze witryny. Sugestię sprawdzono z ustawieniami Londynu i Warszawy. Audyt 22 adresów potwierdził pary językowe, canonical, reguły robots oraz mapę witryny z włączonym indeksowaniem na kopii testowej.

Widget CookieYes sprawdzono na symulowanym banerze i zdarzeniu otwarcia ustawień. Produkcyjna integracja CookieYes, stan indeksowania w Google i potwierdzenie danych firmy wymagają weryfikacji dla domeny klienta.

[Obsługa stopki i nawigacji](docs/EDYCJA.md) · [Instalacja i aktualizacja](docs/HOSTING.md) · [Testy w przeglądarce](tests/stage_four_smoke.py)

## 4C · Edycja treści w Gutenbergu

**19 listopada 2026 · WordPress 7.1.5, PHP 8.3.36, wydanie FIBERLAN 4.1.0.**

- Teksty formularza i cztery komunikaty wysyłki, etykiety języków, filtry katalogu, przycisk zgód, ścieżka nawigacji, spis usług oraz treść i przycisk 404 można zmieniać bezpośrednio w obszarze edycji. Zdjęcia, podpisy, teksty ALT, przyciski, karty i sekcje korzystają z natywnych bloków WordPressa.
- Motyw bazowy zawiera system stylów, szablony PL/EN i części witryny. FIBERLAN Child dziedziczy ich ustawienia, dodaje wzorzec pojedynczej karty usługi i nadpisuje część szablonu fotorelacji. FIBERLAN Core zachowuje dotychczasowy identyfikator wtyczki i nazwy wcześniej zapisanych bloków. Autor obu motywów i wtyczki to Tomasz Majewski.
- Testy w Chromium objęły podmianę treści i obrazów na roboczych kopiach 22 stron, zapis i ponowne otwarcie, obie nawigacje, stopki i szablony 404. Na kopii witryny zmieniono także logo i wspólny adres firmy, dodano i usunięto kartę usługi oraz zmieniono kolejność sekcji. Dwie nowe realizacje utworzono z katalogów PL i EN, wybrano zdjęcia z biblioteki, zapisano teksty ALT i sprawdzono obie karty po publikacji.
- Czysta instalacja uruchomiła motyw potomny z 22 opublikowanymi stronami i czterema oryginalnymi plikami w bibliotece. Na WordPressie 7.1.5 sprawdzono też wizualną zmianę etykiety przycisku zgód ze stopki zapisanej w formacie 4.0. Po przełączeniu testowej witryny na Twenty Twenty-Five sprawdzono formularze, tokeny wysyłki, powiązania językowe i oba katalogi realizacji. Testowa wysyłka PL i EN trafiła do lokalnego Mailpit.

Kod zaplecza lmajewski.pl był niedostępny w udostępnionych repozytoriach. Podstawą wdrożenia była specyfikacja 4C. Testy dotyczyły lokalnych instalacji WordPressa.

[Instrukcja dla redaktora](docs/EDYCJA.md) · [Instalacja i aktualizacja](docs/HOSTING.md) · [Testy edycji 4C](tests/stage_four_c_editor.py)

## Archiwum etapów 4A–4B

**19 listopada 2026 · Etap 4A–4B gotowy do odbioru na środowisku testowym.**

## Etap 4

Dopracowano sześć typów stron w PL i EN na podstawie makiety i rzeczywistych fotografii FIBERLAN. Nowy układ katalogu sprzętu pokazuje spawarkę z akcesoriami i obydwa mierniki Fluke. Nagłówek przykleja się przy przewijaniu, stopka ma lokalny powrót na górę. Lokalny Manrope uzupełnia Britannic Bold. Redaktor może zmienić kadr, podpisy i układ galerii oraz rozpoznać sekcje w widoku listy Gutenberga.

| Obszar | Pliki |
| --- | --- |
| Wygląd, zdjęcia i typografia | `theme/fiberlan/theme.json`, `assets/site.css`, `assets/view.js`, `assets/fonts/Manrope*`, `screenshot.png` w katalogu motywu |
| Części witryny i motyw potomny | `theme/fiberlan/functions.php`, `theme/fiberlan/patterns/header.php`, `footer.php`, `footer-en.php`, `theme/fiberlan-child/style.css` |
| Edytor i języki | `plugin/fiberlan-site/assets/editor.js`, `assets/site.js`, `blocks/projects/block.json`, `inc/languages.php`, nagłówek wtyczki |
| Instalacja i regresja | `compose.yaml`, `dev/start.sh`, `dev/initialize.php`, `dev/cloud-setup.json`, `tests/editor_smoke.py`, `tests/stage_four_smoke.py` |

Sprawdzono oba języki na pięciu szerokościach od 320 do 1440 px, stronę główną do 1920 px, edycję bloków i czystą instalację motywu potomnego. Na testowej kopii z Rank Math sprawdzono dziedziczenie stylów w edytorze i na stronie oraz metadane dla 22 adresów. Do publikacji potrzebne są finalne teksty, akceptacja polityk i weryfikacja integracji z usługami klienta.

[Odbiór wizualny, pomiary i ograniczenia](docs/ODBIOR-ETAP-4.md) · [Edycja](docs/EDYCJA.md)

## Archiwum etapu 3

**19 listopada 2026 · Etap 3 zweryfikowany lokalnie.**

## Etap 3

- Dodano unikalne tytuły i opisy dla 22 adresów, edycję SEO w WordPressie, karty Open Graph i Twitter, ścieżki nawigacji, spis usług, 404 w obu językach oraz 301 po zmianie ścieżki. Mapy witryny uwzględniają oba języki i pomijają robocze polityki. Test obejmował również przekierowanie strony potomnej z UTM i GCLID.
- Dane Schema.org obejmują Organization, LocalBusiness, Service i BreadcrumbList. Na stronach instalatora graf pochodzi z jednego źródła. Z Rank Math 1.0.282 sprawdzono metadane, canonical, hreflang, pojedynczy graf, mapę i `robots.txt` na 22 adresach w odizolowanej instalacji. Dla repozytorium źródłowego Rank Math wygenerowano ponownie mapę autoloadera Composer. Wersja użytkowa powinna pochodzić z dystrybucji WordPressa.
- Przygotowano dwa wzorce stron kampanii i przenoszenie parametrów UTM/GCLID. Testowa strona EN z wzorca miała jeden H1, formularz poza cache i zapisane nadpisania SEO. Po dostarczeniu wiadomości do lokalnego SMTP test ze zdarzeniem odpowiadającym CookieYes potwierdził jeden wpis `fiberlan_lead` po zgodzie, bez danych z formularza. Sprawdzono też brak zdarzenia przy odmowie i po odświeżeniu.
- Oryginalne zdjęcia pozostały w bibliotece. Motyw serwuje responsywne WebP dla trzech oryginalnych fotografii oraz plik WOFF2 o identycznym zestawie glifów. Zmiany zdjęć w Gutenberg nadal zapisują się jako bloki WordPressa.
- Test z działającym cache Nginx sprawdził osobne wejścia PL/EN oraz filtry realizacji. Odpowiedzi formularza miały `no-store` i przy drugim odwiedzeniu nadal omijały cache. Motyw używa w WordPressie sygnału wykluczenia LiteSpeed. Ustawienia LiteSpeed i jednego CDN są w instrukcji wdrożenia.
- Regresja obejmowała 22 adresy w 390 i 1440 px, automatyczne reguły WCAG dla strony głównej, realizacji i formularzy, walidację 22 stron i 11 wzorców w Gutenberg oraz zapis i ponowne otwarcie testowych kopii stron i części szablonu.

| Obszar | Pliki |
| --- | --- |
| SEO, Rank Math, Schema, 404 i 301 | `plugin/fiberlan-site/inc/seo.php`, `seo-copy.php`, `schema.php`, `navigation.php`, szablony `404*.html` |
| Strony kampanii i konwersje | `plugin/fiberlan-site/inc/marketing.php`, `contact.php`, `assets/site.js`, `assets/lead.js` |
| Optymalizacja | `theme/fiberlan/inc/responsive-media.php`, `style.css`, `assets/webp/`, `assets/fonts/BRITANIC.woff2` |
| Testy i instrukcje | `tests/stage_three_smoke.py`, [Pomiary Lighthouse](docs/POMIARY-ETAP-3.md), [SEO, kampanie i cache](docs/SEO-KAMPANIE-WYDAJNOSC.md) |

Przed uruchomieniem produkcyjnym pozostały pomiary PageSpeed Insights na publicznym adresie wdrożenia, weryfikacja LiteSpeed i QUIC.cloud na hostingu, rzeczywisty test CookieYes i Google Consent Mode z identyfikatorami klienta, próba SMTP na właściwej skrzynce oraz zatwierdzenie polityk. Testy Lighthouse dotyczą lokalnego WordPressa. Dane INP i wyniki produkcyjne nie zostały zmierzone.

## Archiwum etapu 2

**19 listopada 2026 · Etap 2 gotowy do odbioru na środowisku testowym.**

## Etap 2

- Zbudowano sześć stron na język (strona główna, O nas, Usługi, Sprzęt, Realizacje i Kontakt), cztery robocze polityki oraz trzy opisy realizacji w dwóch językach. Każdy adres ma własną treść w Gutenbergu, jeden H1 oraz parę PL/EN. Polityki robocze są wyłączone z indeksowania i mapy witryny.
- Wersja PL ma adresy w katalogu głównym. Wersja EN korzysta z odrębnych stron pod `/en/` i oddzielnych części szablonu. Własna wtyczka łączy strony po ID. Przełącznik pamięta ręczny wybór i zachowuje UTM oraz GCLID. Wstępna sugestia uwzględnia język przeglądarki i polską strefę czasową. Bezpośrednie adresy działają bez przekierowania językowego. Dane z geolokalizacji IP nie są zbierane.
- Katalog korzysta ze stron potomnych, kategorii i branż WordPressa. Filtr działa przez odnośniki i parametr adresu. Projekt można dodać w edytorze, a jego tłumaczenie powiązać przez wspólny końcowy slug. Przykłady pokazują diagramy do czasu otrzymania zdjęć z realizacji. Do uzupełnienia pozostają potwierdzone logotypy klientów, zdjęcia projektów i modele urządzeń wymagające potwierdzenia.
- Formularz ma edytowalne etykiety i komunikaty PL/EN. Sprawdza obowiązkowe pola i adres e-mail, nonce, pole przeciw automatom oraz limit prób. Wysyła przez `wp_mail()` na `info@fiberlan.pl` i ustawia zweryfikowany adres użytkownika w nagłówku Reply-To. W testowej konfiguracji SMTP kieruje wszystkie wiadomości do lokalnego Mailpit. Zgłoszenie nie jest zapisywane w WordPressie.
- Moduł „20 lat” i Ribbon jest dostępny jako edytowalna sekcja z natywnym panelem rozwijanym. Zawiera lata 2006–2026 i opis metody. Oświadczenie o wyłączności w Polsce wymaga potwierdzenia.
- Wtyczka obsługuje opcjonalny identyfikator CookieYes. Przy aktywnym API ustawienia zgód można ponownie otworzyć ze stopki. Pełny baner i Consent Mode v2 wymagają konfiguracji i testu z kontem CookieYes. Robocze polityki wymagają zatwierdzenia przez administratora danych.

### Pliki i testy

| Obszar | Pliki i wynik |
| --- | --- |
| Motyw i bloki | `theme/fiberlan`, `plugin/fiberlan-site`. Nowe szablony i style FSE, instalator treści, trzy niestandardowe bloki dla formularza, katalogu i języków. |
| Instalacja | `compose.yaml`, `dev/`. WordPress 7.1.5, PHP 8.3.36, MariaDB 11.4.13 i Mailpit. Instalacja z pustej bazy utworzyła 22 strony. Drugi start zachował identyfikatory i zapisaną zmianę redaktora. |
| Przeglądarka | `tests/stage_two_smoke.py`. 22 adresy × 2 szerokości (390 i 1440 px) przeszły kontrole H1, języka, canonical, hreflang, obrazów, menu i poziomego przepełnienia. Sprawdzono filtrowanie w obu językach, wybór języka z parametrami kampanii i obsługę panelu Ribbon za pomocą Enter/Escape. |
| Dostępność | Wynik automatyczny axe-core 4.10.3 dla strony głównej, realizacji i formularza w obu językach. Zero zgłoszeń dla uruchomionych reguł WCAG A/AA na 390 i 1440 px. |
| Poczta | Oba formularze dostarczyły wiadomości do Mailpit przez SMTP. Odczytano właściwy adres odbiorcy, treść i Reply-To. Sprawdzono błędny nonce, pole przeciw automatom, walidację i HTTP 429. |
| Edytor | `tests/editor_smoke.py --stage-two`. Wszystkie 22 strony i dziewięć wzorców przeszły parsowanie. Zapisano i ponownie otwarto kopie sześciu stron PL, dwóch stron EN oraz nagłówków i stopek obu języków. Zmieniono między innymi wszystkie etykiety i komunikaty formularzy w PL i EN. |
| Mapa witryny | Na odizolowanej kopii z włączonym indeksowaniem WordPress uwzględnił oba języki i wykluczył niezatwierdzone polityki. Instancja deweloperska ma wyłączone indeksowanie. |
| CookieYes | Sprawdzono wywołanie funkcji ponownego otwarcia panelu z testowym callbackiem. Produkcyjny skrypt, zgody i blokowanie tagów oczekują na dane klienta. |

Aby powtórzyć testy, uruchom `./dev/start.sh` i wykonaj poniższe polecenia z zainstalowanymi Python Playwright i Chromium. Flaga `--mail` wysyła dwie wiadomości do lokalnej skrzynki. Limit formularza obejmuje pięć prób w ciągu dziesięciu minut z jednego adresu.

```sh
python tests/stage_two_smoke.py --mail
python tests/editor_smoke.py http://127.0.0.1:8080 .local/admin-password --stage-two
```

Instrukcje edycji i uruchomienia na hostingu znajdują się w [EDYCJA.md](docs/EDYCJA.md) oraz [HOSTING.md](docs/HOSTING.md). Etap 3 obejmuje końcowe metadane i dane strukturalne, Rank Math, analitykę, konfigurację cache i pomiary wydajności. Użycie lekkiej wtyczki projektowej zamiast Polylang umożliwiło niezależną edycję treści bez dodatkowej zależności. Integrację z Rank Math należy zweryfikować na etapie 3.

## Archiwum etapu 1

**19 listopada 2026 · Etap 1 gotowy do odbioru wizualnego.** W bieżącej instancji działa polska strona główna z rzeczywistym zapleczem WordPress. Gałąź projektu to `feature/fiberlan-gutenberg-premium`.

## Zakres i architektura

| Pliki | Rola |
| --- | --- |
| `theme/fiberlan/theme.json`, `style.css` | Paleta, typografia, skala odstępów, wygląd witryny i edytora, układy responsywne oraz obsługa ograniczenia ruchu |
| `templates/`, `parts/` w motywie | Szablony blokowe, główny obszar treści, nagłówek i stopka FSE |
| `patterns/` w motywie | Pięć edytowalnych sekcji strony oraz dwa wzorce części szablonu |
| `functions.php`, `inc/` w motywie | Rejestracja stylów i kategorii, responsywne zdjęcia, opcjonalny instalator strony, media i synchronizowane dane kontaktowe |
| `assets/` w motywie | Logo i fotografie klienta, osadzony Britannic Bold, ilustracje techniczne. Źródła opisuje MATERIALY.md |
| `compose.yaml`, `dev/` | Powtarzalne środowisko WordPress, PHP, Apache i MariaDB oraz proponowane ustawienia startu chmury |
| `tests/` | Testy Chromium dla widoku publicznego i edycji w Gutenbergu |
| `README.md`, `docs/EDYCJA.md` | Instrukcja instalacji i instrukcja dla redaktora |

Treść pięciu sekcji jest zapisywana jako bloki w zwykłej stronie w bazie. Przyciski wyceny i zapytań otwierają program pocztowy. Menu zawiera sześć wymaganych nazw. Pięć pozycji prowadzi przejściowo do sekcji podglądu. W etapie 2 otrzymają osobne strony i odnośniki. W głównej sekcji znajduje się zdjęcie spawarki z obcinarką. Oryginalne logo zachowuje proporcje i kolory. Dla trzech przykładów realizacji zastosowano ilustracje branżowe.

## Wyniki odbioru technicznego

Sprawdzono WordPress 7.1.5, PHP 8.3.36 i MariaDB 11.4.13. Środowisko deweloperskie nasłuchuje na interfejsie lokalnym i ma wyłączone indeksowanie.

| Kontrola | Wynik |
| --- | --- |
| Instalacja na nowej bazie | Utworzono stronę, synchronizowany wzorzec i cztery załączniki. Wszystkie cztery oryginały w Media Library mają identyczne sumy SHA-256 jak źródła. Sprawdzono możliwość zapisu do katalogu przesyłanych plików. |
| Powtórzenie instalacji | Zachowano ID strony, treść, wzorzec i ID mediów. Osobna próba z istniejącą własną stroną główną potwierdziła zachowanie jej ustawień. |
| Gutenberg | Siedem wzorców przeszło parsowanie. Na kopii strony zmieniono 21 akapitów, 11 nagłówków, trzy przyciski i 12 obrazów. Po zapisie i ponownym otwarciu wszystkie 83 bloki strony pozostały prawidłowe. |
| Edytor witryny | Zapisano i ponownie otwarto testowe kopie nagłówka, stopki i kontaktów. Zmieniono etykiety sześciu pozycji menu. Sprawdzono wymianę logo oraz propagację zmiany adresu e-mail do obu części szablonu. |
| Chromium | Szerokości 1920, 1440, 1280, 1024, 768, 390 i 360 px. Każda miała jeden H1, 13 prawidłowo wczytanych obrazów oraz 0 px poziomego przepełnienia. Sprawdzono cele kotwic i obsługę menu klawiaturą. |
| Język, font, zdjęcia | Dokument deklaruje pl-PL. Przyciski menu i link pomijający nawigację mają polskie etykiety. Przeglądarka wczytała Britannic Bold na stronie i w edytorze. Obraz główny ma srcset, sizes i wysoki priorytet. Fotografie kart korzystają z lazy loading. |
| Dostępność | axe-core 4.10.3 przy 390 i 1440 px nie zgłosił naruszeń w automatycznych regułach WCAG A/AA (2.0, 2.1, 2.2). Pełny audyt witryny przewidziano po wdrożeniu kolejnych etapów. |
| PHP | Wszystkie pliki PHP motywu przeszły kontrolę składni w kontenerze WordPressa. |

Powtórzenie testów w działającym środowisku wymaga Pythona z Playwright oraz Chromium. Uruchom w głównym katalogu projektu:

```sh
python tests/home_smoke.py http://127.0.0.1:8080
python tests/editor_smoke.py http://127.0.0.1:8080 .local/admin-password
```

## Do decyzji i dalszego wdrożenia

1. Do akceptacji pozostają wygląd strony głównej, kadry zdjęć, robocze teksty i dane kontaktowe. Dostarczona odmiana Britannic Bold nie ma pełnego polskiego zestawu znaków. Przeglądarka dobiera brakujące litery z kroju zastępczego.
2. Po akceptacji fundamentu etap 2 obejmie pozostałe podstrony, język angielski, formularz, realizacje, moduł Ribbon i dokumenty prywatności. Dane wymagające potwierdzenia przed publikacją obejmują nazwy partnerów oraz deklarację wyłączności technologii.
3. Produkcyjny hosting wymaga osobnej weryfikacji wersji PHP i WordPressa, polskiego pakietu językowego, dostarczania poczty przez SMTP oraz konfiguracji cache. W środowisku lokalnym pobranie pełnego pakietu tłumaczeń rdzenia zwróciło HTTP 403. Część panelu administracyjnego wyświetla się po angielsku.
4. Etapy 3 i 4 obejmą docelowe SEO, CookieYes, konfigurację analityki na podstawie identyfikatorów klienta, pomiary Lighthouse i PageSpeed oraz audyt całej witryny.
5. Działającą konfigurację odtwarzają skrypty w repozytorium. Platforma odrzuciła zapis pól install_script i start_skill w bieżącym szkicu chmury. Ich proponowaną treść zawiera dev/cloud-setup.json. Po przeniesieniu projektu do edytowalnej konfiguracji można zapisać te pola i sprawdzić odtworzenie w nowym zadaniu.

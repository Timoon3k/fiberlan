# FIBERLAN 4.20.0 — FI-3000 i intro 20 lat

Baza: Core 4.17.7. Bez wcześniejszych wariantów jubileuszowych. Main pozostaje bez zmian.

1. Zainstaluj `fiberlan-site.zip` jako aktualizację istniejącej wtyczki FIBERLAN Core (nie osobną wtyczkę). Motywu nie zmieniaj.
2. W kokpicie WordPress przejdź do **Narzędzia → FIBERLAN — zdjęcia i intro**. Wybierz oba oryginalne zdjęcia z paczki dostarczonej w rozmowie (hero: Fujikura, fi: FiberInspector). Zapisz. Zdjęcia zostaną zaimportowane do mediów i bloków Gutenberg PL/EN. Sprawdź status czterech stron. Paczka GitHub zawiera kod, ale nie nowe zdjęcia — można je także dołączyć przed instalacją do `fiberlan-site/assets/`.
3. Wyczyść cache. Intro trwa 2,7 s, raz na sesję na stronie głównej; można je pominąć i wyłączyć z panelu. Aby powtórzyć test dodaj `?intro=1` do adresu strony głównej. Zmniejszony ruch jest respektowany.

Źródła nowych modułów: `patch/fiberlan-site/`. Zachowano pozostałe pliki Core 4.17.7; starsze paczki motywu są archiwalne. Przed produkcją zalecany test na kopii witryny.

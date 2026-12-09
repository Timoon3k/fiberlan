# FIBERLAN 4.20.1 — tylko hero, preloader i FI-3000

Baza: stabilne 4.18.1. Motyw bazowy i potomny pozostają identyczne z bazą. Nie wprowadzamy zmian w typografii, nagłówkach, nawigacji, sekcjach, animacjach scroll, treści ani w dotychczasowym układzie strony. Nie przenosimy wariantów jubileuszowych.

1. Zaktualizuj istniejący FIBERLAN Core paczką `fiberlan-site.zip`. Na stronie używaj motywu 4.18.1 (nie trzeba aktualizować, jeśli jest już aktywny).
2. W **Narzędzia → FIBERLAN — zdjęcia i intro** wgraj dwa oryginalne obrazy: Fujikura w centrum danych (hero) i FI-3000 (sprzęt). Zdjęcia zostaną umieszczone w edytowalnych blokach PL/EN. Można je także dodać przed instalacją do `fiberlan-site/assets/` pod nazwami `fiberlan-hero-datacenter.webp` i `fiberlan-fi3000.webp`. Paczka GitHub nie zawiera nowych zdjęć.
3. Wyczyść cache. Preloader działa tylko na stronach głównych, raz na sesję, ok. 2,7 s; ma przycisk pominięcia i wyłącznik w panelu. `?intro=1` ponawia test.

Źródła zmian w `patch/fiberlan-site/`. Starsze archiwa zbiorcze zachowano z 4.18.1; do aktualizacji użyj wyłącznie `fiberlan-site.zip`. Test na kopii witryny przed wdrożeniem produkcyjnym.

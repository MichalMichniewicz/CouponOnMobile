# BigTeddies_CouponOnMobile module

Nowy atrybut jest przechowywany w oddzienlej tabeli. Dzięki temu nie modyfikuję tabeli oryginalnej minimalizując
zagrożenie konfliktów podczas aktualizacji Magento.

Zostało dodana walidacja podczas akceptacji kodudu rabatowego. Sprawdzany jest czy kod jest użyty z aplikacji mobilnej. 
Jeśli mam oznaczenie że powien być onMobile, a nagłówek device nie istnieje lub jest inny niż mobile zwrócony zostanie 
komunikat. 

Moduł wymaga jeszcze kilku poprawek np. ukrywanie pola on mobile gdy w regule podczas gdy cupon type ma wrtość 1.

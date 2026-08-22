# Laravel Hotel & Room Reservation Engine

A full-scale hotel room reservation engine built on Laravel. It manages room availability calendars, prevents double bookings with database row locks, and calculates dynamic seasonal rates.

## ðŸ¨ Features
- **Availability Checker:** Date range query with overlap detection (whereRaw date collisions).
- **Dynamic Pricing:** Weekend surcharges, holiday multipliers, and length-of-stay discounts.
- **Guest Management:** Booking confirmation emails, invoice PDF generator, and check-in QR passes.

## ðŸ“… API Example

`ash
# Check room availability
curl -G http://localhost:8000/api/rooms/availability \
  --data-urlencode "check_in=2026-10-01" \
  --data-urlencode "check_out=2026-10-05" \
  --data-urlencode "guests=2"
`

## ðŸ‘¨â€ðŸ’» Author
**Riazul Islam Rifat**  
GitHub: [@code-with-rifat](https://github.com/code-with-rifat)
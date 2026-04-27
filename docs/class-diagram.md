# Diagramme de classes

```mermaid
classDiagram
    class User {
        +bigint id
        +string name
        +string email
        +string password
        +string role
        +datetime email_verified_at
        +bool isAdmin()
        +bool isPassenger()
    }

    class TransportCard {
        +bigint id
        +bigint user_id
        +string card_number
        +string holder_name
        +enum card_type
        +enum status
        +decimal balance
        +datetime issued_at
        +datetime last_recharged_at
    }

    class TicketOrder {
        +bigint id
        +bigint user_id
        +string reference
        +enum ticket_type
        +date journey_date
        +decimal amount
        +enum status
        +string qr_token
        +datetime purchased_at
        +json metadata
    }

    class CardRecharge {
        +bigint id
        +bigint user_id
        +bigint transport_card_id
        +string reference
        +decimal amount
        +decimal balance_before
        +decimal balance_after
        +string payment_method
        +enum status
        +datetime recharged_at
        +json metadata
    }

    class Payment {
        +bigint id
        +bigint user_id
        +string payable_type
        +bigint payable_id
        +string provider
        +string provider_reference
        +decimal amount
        +string currency
        +enum status
        +text checkout_url
        +json metadata
        +json raw_payload
        +datetime paid_at
    }

    class TransportLine {
        +bigint id
        +string code
        +string name
        +string origin
        +string destination
        +text description
        +string color
        +decimal fare_single
        +decimal fare_day_pass
        +decimal fare_student
        +int sort_order
        +bool active
    }

    class TransportStop {
        +bigint id
        +string code
        +string name
        +string address
        +decimal latitude
        +decimal longitude
        +bool active
    }

    class TransportLineStop {
        +bigint id
        +bigint transport_line_id
        +bigint transport_stop_id
        +int position
        +int estimated_minutes
        +bool is_main
    }

    class ServiceAppointment {
        +bigint id
        +bigint user_id
        +string reference
        +enum service_type
        +string subject
        +date appointment_date
        +time appointment_time
        +enum status
        +text notes
        +json documents
    }

    class SupportRequest {
        +bigint id
        +bigint user_id
        +bigint handled_by_id
        +string reference
        +enum category
        +string subject
        +text message
        +enum status
        +text response
        +datetime responded_at
    }

    class Promotion {
        +bigint id
        +string title
        +string slug
        +string summary
        +text description
        +string audience
        +decimal discount_value
        +date starts_at
        +date ends_at
        +string banner_image
        +bool active
    }

    User "1" o-- "0..*" TransportCard : possede
    User "1" o-- "0..*" TicketOrder : passe
    User "1" o-- "0..*" CardRecharge : effectue
    User "1" o-- "0..*" ServiceAppointment : demande
    User "1" o-- "0..*" SupportRequest : cree
    User "1" o-- "0..*" Payment : paie
    User "1" --> "0..*" SupportRequest : traite

    TransportCard "1" o-- "0..*" CardRecharge : recoit

    TransportLine "1" *-- "1..*" TransportLineStop : compose
    TransportStop "1" *-- "0..*" TransportLineStop : compose
    TransportLineStop "*" --> "1" TransportLine : ligne
    TransportLineStop "*" --> "1" TransportStop : arret

    TicketOrder "1" o-- "0..1" Payment : regle par
    CardRecharge "1" o-- "0..1" Payment : reglee par
    Payment "0..*" --> "0..1" TicketOrder : payable_type
    Payment "0..*" --> "0..1" CardRecharge : payable_type
```

## Notes

- `*--` represente une composition: `TransportLineStop` depend de la ligne et de l'arret, car les cles etrangeres utilisent `cascadeOnDelete`.
- `o--` represente une aggregation: les objets appartiennent fonctionnellement a `User`, `TransportCard`, `TicketOrder` ou `CardRecharge`, mais plusieurs relations sont nullable avec `nullOnDelete`.
- `Payment` utilise une relation polymorphique Laravel: un paiement peut etre lie a une commande de ticket (`TicketOrder`) ou a une recharge de carte (`CardRecharge`).
- `SupportRequest.handled_by_id` pointe vers un autre `User`, generalement un administrateur; c'est une association simple, pas une composition.

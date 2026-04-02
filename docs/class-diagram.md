# Class Diagram

```mermaid
classDiagram
    class User {
      +id
      +name
      +email
      +password
      +role
    }

    class Ticket {
      +id
      +user_id
      +type
      +price
      +status
      +issued_at
    }

    class Recharge {
      +id
      +user_id
      +card_number
      +amount
      +balance_after
      +created_at
    }

    class Route {
      +id
      +name
      +origin
      +destination
      +schedule
    }

    class Complaint {
      +id
      +user_id
      +subject
      +message
      +status
    }

    class Promotion {
      +id
      +title
      +description
      +start_date
      +end_date
    }

    User "1" --> "many" Ticket
    User "1" --> "many" Recharge
    User "1" --> "many" Complaint
    Route "1" --> "many" Ticket
    Promotion "many" --> "many" User
```

# Use Case Diagram

```mermaid
flowchart LR
    U[Passenger] --> A[Create account]
    U --> B[Login]
    U --> C[Buy ticket]
    U --> D[Recharge card]
    U --> E[Check routes]
    U --> F[Submit complaint]
    U --> G[View promotions]

    Admin[Transport admin] --> H[Manage tickets]
    Admin --> I[Manage routes]
    Admin --> J[Manage complaints]
    Admin --> K[Manage promotions]
```

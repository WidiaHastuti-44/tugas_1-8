# CLASS DIAGRAM OOP SIKA

## Hubungan Antarclass

```mermaid
classDiagram
    CivitasAkademika <|-- Mahasiswa
    CivitasAkademika <|-- Dosen

    class CivitasAkademika {
        #nama: string
        #email: string
        +__construct(nama, email)
        +getNama(): string
        +getEmail(): string
    }

    class Mahasiswa {
        -nim: string
        -angkatan: int
        +__construct(nim, nama, email, angkatan)
        +getNim(): string
        +getAngkatan(): int
        +labelIdentitas(): string
    }

    class Dosen {
        -nidn: string
        +__construct(nidn, nama, email)
        +getNidn(): string
        +labelIdentitas(): string
    }
<?php
class LocataireModel
{
    private ?int $id;
    private string $nom;
    private string $email;
    private string $adresse;
    private string $password;

    public function __construct(
        ?int $id = null,
        string $nom = '',
        string $email = '',
        string $adresse = '',
        string $password = ''
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->adresse = $adresse;
        $this->password = $password;
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
     public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    // Setters
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    // Convertir en tableau (équivalent de toJson())
    public function toArray(): array
    {
        return [
            'locataire_id' => $this->id,
            'nom' => $this->nom,
            'email' => $this->email,
            'adresse' => $this->adresse,
            'password' => $this->password,
        ];
    }

    // Construire depuis un tableau (équivalent de fromJson())
    public static function fromArray($data): LocataireModel
    {
        return new LocataireModel(
            $data['locataire_id'] ?? null,
            $data['nom'] ?? '',
            $data['email'] ?? '',
            $data['adresse'] ?? '',
            $data['password'] ?? ''
        );
    }
}

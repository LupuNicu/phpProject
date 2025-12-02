# Proiect PHP pentru Laboratorul Jenkins

Acest este un proiect PHP simplu creat pentru laboratorul de configurare Jenkins. Proiectul conține clase simple și teste unitare pentru demonstrarea funcționalității pipeline-ului CI/CD.

## Structura Proiectului

```
phpProject/
├── src/
│   ├── Calculator.php      # Clasă pentru operații matematice
│   └── StringHelper.php    # Clasă pentru operații pe string-uri
├── tests/
│   ├── CalculatorTest.php  # Teste pentru Calculator
│   └── StringHelperTest.php # Teste pentru StringHelper
├── composer.json           # Dependențe PHP
├── phpunit.xml            # Configurare PHPUnit
├── Jenkinsfile            # Pipeline Jenkins
└── README.md              # Acest fișier
```

## Instalare

1. Instalează dependențele:
```bash
composer install
```

2. Rulează testele:
```bash
vendor/bin/phpunit tests/
```

## Clase

### Calculator
Clasă pentru operații matematice de bază:
- `add($a, $b)` - Adună două numere
- `subtract($a, $b)` - Scade două numere
- `multiply($a, $b)` - Înmulțește două numere
- `divide($a, $b)` - Împarte două numere
- `power($base, $exponent)` - Calculează puterea

### StringHelper
Clasă pentru operații pe string-uri:
- `reverse($str)` - Inversează un string
- `toUpperCase($str)` - Convertește la majuscule
- `toLowerCase($str)` - Convertește la minuscule
- `isPalindrome($str)` - Verifică dacă este palindrom
- `wordCount($str)` - Numără cuvintele

## Teste

Proiectul conține teste unitare complete pentru ambele clase. Toate testele ar trebui să treacă.

## Jenkins Pipeline

Proiectul include un `Jenkinsfile` care:
1. Instalează dependențele prin Composer
2. Rulează testele unitare cu PHPUnit


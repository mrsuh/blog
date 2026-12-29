<?php

namespace App\Dataset;

use App\Dto\Article;
use App\Dto\Mention;
use App\Dto\Repost;

class ArticleDataset
{
    /**
     * @return array<int, Article[]>
     */
    public static function get(): array
    {
        return [
            2026 => [
                Article::create(
                    'SST39SF020A Programmer',
                    'Building an Arduino Uno programmer for SST39SF020A Flash memory, with shift registers, LED diagnostics, and a Python serial interface',
                    '/articles/2026/sst39sf020a-programmer/',
                    '2026-12-28',
                    ["SST39SF020A", "Flash memory", "ROM programmer", "Arduino Uno", "74HC595", "shift registers", "Python", "serial communication", "LED diagnostics", "Z80 computer"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ), 
                Article::create(
                    'Building a Crystal Oscillator for a Z80 Computer',
                    'Building and testing a 3.6864 MHz crystal oscillator for a Z80 computer, from breadboard to PCB',
                    '/articles/2026/building-crystal-oscillator-for-z80-computer/',
                    '2026-10-28',
                    ["crystal oscillator", "Z80 computer", "3.6864 MHz crystal", "74HCT04", "clock circuit", "logic analyzer", "PCB", "KiCad"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'MySQL Indexes and OFFSET Pagination',
                    'Explores how MySQL indexes handle OFFSET pagination and compares ways to improve query performance',
                    '/articles/2026/mysql-indexes-and-offset-pagination/',
                    '2026-09-09',
                    ["MySQL", "MySQL OFFSET pagination", "MySQL query optimization", "MySQL InnoDB indexes", "covering index", "cursor pagination", "secondary index", "clustered index", "explain analyze"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    '4 Bit Adder',
                    '4 Bit Adder with implementation',
                    '/articles/2026/4-bit-adder/',
                    '2026-03-11',
                    ["Adder", "4-bit Adder", "Binary Addition", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'Half Adder using transistors',
                    'Half Adder using transistors with truth table, and practical implementation',
                    '/articles/2026/half-adder-using-transistors/',
                    '2026-02-25',
                    ["Half Adder", "2N2222A", "Transistor Logic", "XOR Gate", "AND Gate", "Binary Addition", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'XOR Gate using transistors',
                    'XOR Gate using transistors with truth table, schematic, and practical implementation',
                    '/articles/2026/xor-gate-using-transistors/',
                    '2026-02-12',
                    ["XOR gate", "XOR logic gate", "digital logic gate", "transistor XOR gate", "boolean logic", "2N2222A transistor", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'OR Gate using transistors',
                    'OR Gate using transistors with truth table, schematic, and practical implementation',
                    '/articles/2026/or-gate-using-transistors/',
                    '2026-01-29',
                    ["OR gate", "OR logic gate", "digital logic gate", "transistor OR gate", "boolean logic", "2N2222A transistor", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'NAND Gate using transistors',
                    'NAND Gate using transistors with truth table, schematic, and practical implementation',
                    '/articles/2026/nand-gate-using-transistors/',
                    '2026-01-15',
                    ["NAND gate", "NAND logic gate", "digital logic gate", "transistor NAND gate", "boolean logic", "2N2222A transistor", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
                Article::create(
                    'AND Gate using transistors',
                    'AND Gate using transistors with truth table, schematic, and practical implementation',
                    '/articles/2026/and-gate-using-transistors/',
                    '2026-01-01',
                    ["AND gate", "AND logic gate", "digital logic gate", "transistor AND gate", "boolean logic", "2N2222A transistor", "truth table", "digital electronics", "discrete logic circuit", "electronics basics"],
                    active: true,
                    reposts: [],
                    views: 0,
                    pdfVersion: false,
                    abstract: '',
                ),
            ],
            2024 => [
                Article::create(
                    'SQLite Index Visualization: Search',
                    'Visualizes SQLite B-Tree index search operations, detailing internal navigation and data retrieval processes',
                    '/articles/2024/sqlite-index-visualization-search/',
                    '2024-12-01',
                    ["SQLite", "index search", "B-Tree", "query performance", "database internals", "chart", "visualization"],
                    reposts: [
                        Repost::create('https://news.ycombinator.com/item?id=42294315'),
                        Repost::create('https://www.linkedin.com/feed/update/urn:li:share:7269268321370316800/'),
                        Repost::create('https://www.reddit.com/r/sqlite/comments/1h4qlb5/sqlite_index_visualization_search/'),
                        Repost::create('https://x.com/mrsuh6/status/1863503949845647506'),
                    ],
                    views: 0,
                    pdfVersion: true,
                    abstract: 'This article explains how SQLite searches for data inside an index and shows the process step by step with visualizations. It describes how SQLite performs binary searches within index pages and how debugging mode can reveal detailed information about page reads, cell comparisons, and search operations. Custom code was added to track and display the pages and cells accessed during each search, creating clear visual diagrams of index activity. The article demonstrates different types of queries, including equality, range, expression-based, and multi-column searches, and compares how ascending and descending indexes work. The results help developers understand how SQLite navigates indexes and how query structure and index order affect performance.',
                    doi: 'https://doi.org/10.5281/zenodo.17408904'
                ),
                Article::create(
                    'SQLite Index Visualization: Structure',
                    'Explores SQLite B-Tree index structure with visualizations, explaining on-disk and in-memory storage mechanisms',
                    '/articles/2024/sqlite-index-visualization-structure/',
                    '2024-11-05',
                    ["SQLite", "chart", "index structure", "B-Tree", "data storage", "visualization"],
                    reposts: [
                        Repost::create('https://news.ycombinator.com/item?id=42134964'),
                        Repost::create('https://www.linkedin.com/feed/update/urn:li:share:7262817103374602240/'),
                        Repost::create('https://www.reddit.com/r/sqlite/comments/1gr1tgl/sqlite_index_visualization/'),
                        Repost::create('https://x.com/mrsuh6/status/1857048728688824363'),
                    ],
                    mentions: [
                        Mention::create(
                            'La veille des Ours',
                            'https://www.linkedin.com/pulse/la-veille-des-ours-n41-bearstech-ejmqf',
                            '2024-11-22',
                            'Visualiser la structure des index SQLite
Anton Sukhachev explore en profondeur la structure des index dans SQLite. Il examine comment les index sont stockés sur disque et en mémoire, en se concentrant sur la structure en B-Tree utilisée par SQLite. Sukhachev développe des outils pour analyser et visualiser ces structures, facilitant ainsi la compréhension de leur organisation interne.'
                        )
                    ],
                    views: 0,
                    pdfVersion: true,
                    abstract: 'This article explores how SQLite stores and organizes index data on disk and in memory. It explains the structure of pages and cells inside a B-Tree, the main data structure used for indexes in SQLite. To better understand how indexes work, the author created custom C functions to extract and visualize index data, showing how pages and cells are linked and how data grows as records increase from 1 to 1,000,000. The article compares different index types - ascending, descending, expression-based, unique, partial, and multi-column - and shows how commands like VACUUM and REINDEX optimize storage. The visualizations help developers clearly see how index structures evolve and how SQLite efficiently manages data internally.',
                    doi: 'https://doi.org/10.5281/zenodo.17408834'
                ),
            ],
            2023 => [
                Article::create(
                    'How I Wrote PHP Skeleton For Bison',
                    'Shares insights into developing a PHP skeleton for Bison, offering a behind-the-scenes look at the process',
                    '/articles/2023/how-i-wrote-php-skeleton-for-bison/',
                    '2023-09-15',
                    ["PHP", "Bison"],
                    views: -1,
                ),
                Article::create(
                    'JSON parser with PHP and Bison',
                    'Explains constructing a JSON parser using PHP and Bison, enabling efficient JSON data handling',
                    '/articles/2023/json-parser-with-php-and-bison/',
                    '2023-04-03',
                    ["JSON", "PHP", "Bison", "data serialization", "performance benchmarking", "language tooling"],
                    views: 788,
                ),
                Article::create(
                    'Nginx parser with PHP and Bison',
                    'Details creating an Nginx configuration parser with PHP and Bison, improving server configuration management',
                    '/articles/2023/nginx-parser-with-php-and-bison/',
                    '2023-03-27',
                    ["Nginx", "PHP", "Bison", "parser", "web server configuration", "software tooling"],
                    views: 1_043,
                ),
                Article::create(
                    'AST parser with PHP and Bison',
                    'Guides on building an Abstract Syntax Tree (AST) parser using PHP and Bison, aiding in code analysis and manipulation',
                    '/articles/2023/ast-parser-with-php-and-bison/',
                    '2023-03-19',
                    ["PHP", "AST", "AST parser", "Bison", "syntax tree", "compiler construction", "language internals"],
                    views: 1_218,
                ),
                Article::create(
                    'PHP Skeleton for Bison',
                    'Introduces a PHP skeleton for Bison parser generator, facilitating seamless parser integration into PHP projects',
                    '/articles/2023/php-skeleton-for-bison/',
                    '2023-03-13',
                    ["PHP", "Bison", "parser generator", "language tooling", "scaffolding", "software architecture", "skeleton"],
                    views: 2_771,
                ),
                Article::create(
                    'Few steps to make your docker image smaller',
                    'Offers practical tips for reducing Docker image size, enhancing container efficiency and performance',
                    '/articles/2023/few-steps-to-make-your-docker-image-smaller/',
                    '2023-02-20',
                    ["PHP", "Docker", "container image size", "optimization", "multi-stage build", "devops best practices"],
                    views: 170
                ),
            ],
            2022 => [
                Article::create(
                    'How PHP engine builds AST',
                    'Delves into the PHP engine\'s process of constructing Abstract Syntax Trees during code compilation',
                    '/articles/2022/how-php-engine-builds-ast/',
                    '2022-09-05',
                    ["PHP", "PHP engine", "Zend Engine", "AST", "parsing pipeline", "compiler internals"],
                    reposts: [
                        Repost::create('https://news.ycombinator.com/item?id=32725170'),
                    ],
                    views: 2_302,
                    pdfVersion: true,
                    abstract: 'This article explains how the PHP engine builds an Abstract Syntax Tree (AST) from PHP code. It describes how the lexer and parser work together inside the Zend Engine. The lexer is generated with re2c, and the parser is created with Bison using grammar rules written in BNF. The post shows how tokens are recognized, how they are converted into AST nodes, and how the functions zendlex, zendparse, and zend_compile_string_to_ast are connected. It also includes examples of getting and printing the real PHP AST through FFI. The article helps developers understand how PHP translates code into an internal structure before execution.',
                    doi: 'https://doi.org/10.5281/zenodo.17408508'
                ),
                Article::create(
                    'Parsing with PHP, Bison and re2c',
                    'Explores parsing techniques using PHP, Bison, and re2c, demonstrating how to build efficient parsers',
                    '/articles/2022/parsing-with-php-bison-and-re2c/',
                    '2022-08-26',
                    ["Parsing", "PHP", "Bison", "re2c", "compiler tools", "language processing"],
                    views: 1_132,
                ),
                Article::create(
                    'Telegram bot that monitors currency availability in Tinkoff ATMs',
                    'Describes creating a Telegram bot that tracks currency availability in Tinkoff ATMs, enhancing user convenience',
                    '/articles/2022/telegram-bot-that-monitors-currency-availability-in-tinkoff-atms/',
                    '2022-04-02',
                    ["Telegram bot", "automation", "currency monitoring", "fintech", "PHP", "API"],
                    views: 5_600
                ),
                Article::create(
                    'Comparing PHP Collections',
                    'Compares different approaches to handling collections in PHP, evaluating type safety, IDE support, and performance',
                    '/articles/2022/comparing-php-collections/',
                    '2022-03-22',
                    ["PHP", "collections library", "data structures", "performance comparison", "collections", "generics"],
                    views: 1_425,
                    pdfVersion: true,
                    abstract: 'This article compares different ways to create and use collections in PHP: arrays, Psalm annotation templates, monomorphic generics, and type-erased generics. Each approach is tested for type safety, IDE support, static analysis, memory usage, and performance. The results show that arrays use the least memory and are the fastest, but they do not provide type checks at runtime. The Psalm annotations help static analysis and IDE hints but still rely on documentation rather than real type checks. Monomorphic generics, implemented using the mrsuh/php-generics library, allow real type checking but lack IDE and static analysis support. The article concludes that arrays with annotations are best for simple cases, while Psalm annotations are more suitable for complex data structures.',
                    doi: 'https://doi.org/10.5281/zenodo.17408583'
                ),
                Article::create(
                    'Generics implementation approaches',
                    'Discusses various methods for implementing generics in programming, providing simple examples for clarity',
                    '/articles/2022/generics-implementation-approaches/',
                    '2022-02-08',
                    ["PHP", "Java", "Hack", "C++", "generics", "type system", "monomorphization", "reification", "type erasure"],
                    views: 923,
                    pdfVersion: true,
                    abstract: 'This article explains the main ways to implement generics in programming languages, using simple PHP, Hack, Java, and C++ examples. It describes three common approaches - type erasure, reification, and monomorphization - and compares how they handle type checking and reflection during static analysis, compile time, and runtime. The article also provides visibility tables to show what type information is available in each stage. Real examples demonstrate how Java uses type erasure, Hack supports reified generics, and C++ templates represent monomorphization. The author also introduces a PHP library that brings monomorphic generics to PHP.',
                    doi: 'https://doi.org/10.5281/zenodo.17408648'
                ),
            ],
            2021 => [
                Article::create(
                    'PHP Generics. Right here. Right now',
                    'Introduces a solution for implementing generics in PHP, providing a practical approach for developers',
                    '/articles/2021/php-generics-right-here-right-now/',
                    '2021-09-14',
                    ["PHP", "generics", "type system", "language design", "implementation"],
                    views: 16_000
                ),
            ],
            2020 => [
                Article::create(
                    'RC boat with ESP8266 NodeMCU',
                    'Chronicles developing a remote-controlled boat powered by ESP8266 NodeMCU, from prototype to final model',
                    '/articles/2020/rc-boat-with-esp8266-nodemcu/',
                    '2020-11-03',
                    ["RC boat", "ESP8266", "NodeMCU", "IoT", "embedded project", "DIY"],
                    reposts: [
                        Repost::create('https://www.reddit.com/r/esp8266/comments/1gsieks/rc_boat_with_esp8266/'),
                    ],
                    views: 19_000
                ),
                Article::create(
                    'RC car with ESP8266 NodeMCU and LEGO',
                    'Details constructing a remote-controlled car using ESP8266 NodeMCU and LEGO components, blending electronics and creativity',
                    '/articles/2020/rc-car-with-esp8266-nodemcu-and-lego/',
                    '2020-09-21',
                    ["RC car", "ESP8266", "NodeMCU", "Lego", "IoT", "embedded systems", "DIY"],
                    views: 6_200
                ),
                Article::create(
                    'Looking for the most interesting articles on the site',
                    'Curates a list of engaging articles available on the website, spanning various topics',
                    '/articles/2020/looking-for-the-most-interesting-articles-on-the-site/',
                    '2020-09-17',
                    ['research'],
                    views: 1_300
                ),
                Article::create(
                    'How I migrated my hobby project to k8s',
                    'Shares the experience of migrating a personal project to Kubernetes (k8s), highlighting challenges and solutions',
                    '/articles/2020/how-i-migrated-my-hobby-project-to-k8s/',
                    '2020-01-21',
                    ["Kubernetes", "docker", "migration", "devops", "hobby project", "container orchestration"],
                    views: 8_700
                ),
            ],
            2019 => [
                Article::create(
                    'Comparing PHP FPM, PHP PPM, Nginx Unit, ReactPHP, and RoadRunner',
                    'Evaluates various PHP process managers and servers, comparing performance and features',
                    '/articles/2019/comparing-php-fpm-php-ppm-nginx-unit-react-php-and-road-runner/',
                    '2019-01-14',
                    ["PHP", "PHP-FPM", "PHP-PPM", "Nginx Unit", "ReactPHP", "RoadRunner", "runtime performance", "benchmark", "concurrency"],
                    views: 52_000,
                    pdfVersion: true,
                    abstract: 'This article compares the performance of several PHP application servers: PHP FPM, PHP PPM, Nginx Unit, ReactPHP, and RoadRunner. Tests were made with Symfony 4 and PHP 7.2 using Yandex Tank under different loads — 100, 500, 1000, and 10,000 requests per second. Each service was run in Docker containers with the same environment to get fair results. The study measured response time, CPU load, and memory usage. The results show that RoadRunner and ReactPHP give the fastest responses, while Nginx Unit offers a good balance between speed, stability, and easy setup. The article also provides detailed test configurations, performance charts, and recommendations for choosing the right PHP server for high-load projects.',
                    doi: 'https://doi.org/10.5281/zenodo.17408285'
                ),
            ],
            2018 => [
                Article::create(
                    'Mafia with Go, Vanila JS, and WebSockets',
                    'Describes developing an online version of the Mafia game using Go, Vanilla JavaScript, and WebSockets',
                    '/articles/2018/mafia-with-go-vanila-js-and-websockets/',
                    '2018-10-05',
                    ["Go", "Vanilla JS", "WebSockets", "game development", "real-time application", "gamedev"],
                    views: 11_000
                ),
            ],
            2017 => [
                Article::create(
                    'Architecture of a service for collecting and classifying housing ads',
                    'Details designing and implementing a service dedicated to aggregating and categorizing housing ads',
                    '/articles/2017/architecture-of-a-service-for-collecting-and-classifying-housing-ads/',
                    '2017-12-04',
                    ["Service architecture", "data collection", "real-estate ads", "machine learning", "software engineering"],
                    views: 9_300,
                ),
                Article::create(
                    'Classifying housing ads: In search of the best solution',
                    'Explores methods for classifying housing advertisements, seeking the most effective approach',
                    '/articles/2017/classifying-housing-ads-in-search-of-the-best-solution/',
                    '2017-05-14',
                    ["Machine learning", "housing ads", "classification", "real-estate data", "natural language processing", "tomita"],
                    views: 12_000,
                    pdfVersion: true,
                    abstract: 'This article presents a practical exploration of text classification techniques applied to real-world housing advertisements. The author describes three successive approaches to classifying rental listings: regular expressions, neural networks, and lexical (syntax) analysis. Each method was tested on a dataset of approximately 8,000 ads collected from social networks. The regular expression approach achieved 72.61% accuracy, while a neural network based on n-grams reached 77.13%. The final method, using the Tomita parser for lexical analysis, achieved 93.40% accuracy and additionally extracted structured information such as price, location, and contact details. The study demonstrates that for small datasets and high-accuracy requirements, custom lexical analyzers can outperform machine learning models. The article also describes the supporting infrastructure, including services for data collection, classification, and visualization, built with PHP, Go, and Node.js.',
                    doi: 'https://doi.org/10.5281/zenodo.17392703'
                ),
                Article::create(
                    'Continuous delivery with Travis CI and Ansible',
                    'Explains setting up continuous delivery pipelines using Travis CI and Ansible for automated deployments',
                    '/articles/2017/continuous-delivery-with-travis-ci-and-ansible/',
                    '2017-04-03',
                    ["Continuous delivery", "Travis CI", "Ansible", "devops", "automation"],
                    views: 11_000
                ),
            ],
            2015 => [
                Article::create(
                    'Nginx + Lua + Redis. Efficiently processing sessions and delivering data',
                    'Discusses combining Nginx, Lua, and Redis to handle sessions and data delivery efficiently',
                    '/articles/2015/nginx-lua-redis-efficiently-processing-sessions-and-delivering-data/',
                    '2015-11-11',
                    ["Nginx", "Lua", "Redis", "session processing", "high-performance web", "embedded scripting"],
                    views: 38_000
                ),
                Article::create(
                    'SonarQube. Checking code quality',
                    'Introduces SonarQube as a tool for assessing code quality, outlining setup and usage',
                    '/articles/2015/sonarqube-checking-code-quality/',
                    '2015-05-29',
                    ["SonarQube", "code quality", "static analysis", "software metrics", "PHP"],
                    views: 98_000
                ),
                Article::create(
                    'Migration from Symfony 2.0 to 2.6',
                    'Shares the process and challenges encountered while upgrading a project from Symfony 2.0 to 2.6',
                    '/articles/2015/migration-from-symfony-2-0-to-2-6/',
                    '2015-05-20',
                    ["Symfony", "migration", "PHP", "framework upgrade", "software maintenance"],
                    views: 5_400
                ),
            ]
        ];
    }
}

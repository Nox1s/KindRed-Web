<?php
declare(strict_types=1);

return [
    'settings' => [
        'name'                   => 'KindRed',
        'domain'                 => 'kindredd.ru',
        'ip'                     => 'kindred.imba.land',
        'port'                   => 25565,
        'version'                => '1.21.X',
        'locales'                => ['ru', 'en'],
        'default_locale'         => 'ru',
        'status_cache_ttl'       => 45,
        'vanilla_donate_enabled' => false,
        'announcement'           => [
            'enabled' => true,
            'text'    => [
                'ru' => 'Скидка 45% на все привилегии Anarchy по промокоду Nox1S2602!',
                'en' => '45% OFF all Anarchy ranks with promo code Nox1S2602!',
            ],
            'url'     => '/donate',
        ],
        'promo' => [
            'enabled'  => true,
            'code'     => 'Nox1S2602',
            'discount' => 45,
            'ingame'   => '/code Nox1s',
            'bonus'    => [
                'ru' => 'В игре: /code Nox1s → 3 кейса с донатом + 2 кейса с донат-валютой + 5 кейсов с обычной валютой',
                'en' => 'In-game: /code Nox1s → 3 rank crates + 2 premium currency crates + 5 standard currency crates',
            ],
        ],
        'contacts' => [
            'discord'  => 'https://discord.gg/6KgAYFeXNS',
            'vk'       => 'https://vk.com/kindred2602',
            'telegram' => 'https://t.me/MadeInKindRed',
            'shop'     => 'https://shop.kindredd.ru',
            'email'    => 'kind2602red@gmail.com',
        ],
        'nav' => [
            ['id' => 'home',   'href' => '/',       'icon' => 'fas fa-home',            'key' => 'nav.home',   'accent' => false],
            ['id' => 'rules',  'href' => '/rules',  'icon' => 'fas fa-scroll',          'key' => 'nav.rules',  'accent' => false],
            ['id' => 'donate', 'href' => '/donate', 'icon' => 'fas fa-gem',             'key' => 'nav.donate', 'accent' => true],
            ['id' => 'vote',   'href' => '/vote',   'icon' => 'fas fa-thumbs-up',       'key' => 'nav.vote',   'accent' => false],
            ['id' => 'links',  'href' => '/links',  'icon' => 'fas fa-compass',         'key' => 'nav.links',  'accent' => false],
            ['id' => 'help',   'href' => '/help',   'icon' => 'fas fa-circle-question', 'key' => 'nav.help',   'accent' => false],
        ],
    ],

    'ranks' => [
        'anarchy' => [
            [
                'slug' => 'baron', 'name' => '♚ Baron ♚', 'icon' => 'fas fa-chess-king', 'color' => '#38bdf8',
                'old' => '25₽', 'price' => '14₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Baron в чате и табе', '/feed — восстановить голод', '/depth — узнать высоту', '/afk — режим АФК', '/ec — открыть эндер-сундук', '/clear — очистить инвентарь', '/tpahere — запрос телепорта к себе', '/ignore — заблокировать игрока', '/kit Baron — набор привилегии', '4 точки дома · 6 слотов аукциона · 5 баз', 'Роль в Discord'],
                    'en' => ['Baron prefix in chat & tab', '/feed — restore hunger', '/depth — check altitude', '/afk — toggle AFK', '/ec — portable ender chest', '/clear — clear inventory', '/tpahere — teleport request', '/ignore — block player', '/kit Baron', '4 homes · 6 auction slots · 5 bases', 'Discord role'],
                ],
            ],
            [
                'slug' => 'guardion', 'name' => '🛡 Guardion 🛡', 'icon' => 'fas fa-shield-halved', 'color' => '#eab308',
                'old' => '56₽', 'price' => '31₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Guardion в чате и табе', '/ptime и /pweather — личное время и погода', '/tptoggle — отключить телепортации', '/skull — получить голову игрока', '/getpos — узнать координаты', '/ext и /heal — потушить и вылечить себя', '/kit Guardion — набор привилегии', '6 точек дома · 8 слотов аукциона · 7 баз', 'Зарплата: 100 монет', '+ все возможности Baron'],
                    'en' => ['Guardion prefix in chat & tab', '/ptime & /pweather — personal time/weather', '/tptoggle — toggle teleports', '/skull — get player head', '/getpos — check coordinates', '/ext & /heal — extinguish & heal', '/kit Guardion', '6 homes · 8 auction slots · 7 bases', 'Salary: 100 coins', '+ all Baron perks'],
                ],
            ],
            [
                'slug' => 'hero', 'name' => '🔱 Hero 🔱', 'icon' => 'fas fa-bolt', 'color' => '#a855f7',
                'old' => '76₽', 'price' => '42₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Hero в чате и табе', '/repair — ремонт предмета', '/near — игроки поблизости', '/msgtoggle — закрыть личные сообщения', '/day и /night — смена времени суток', '/gc и /motd — инфо о сервере', '/kit Hero — набор привилегии', '8 точек дома · 10 слотов аукциона · 9 баз', 'Зарплата: 300 монет', '+ все возможности Guardion'],
                    'en' => ['Hero prefix in chat & tab', '/repair — repair item', '/near — nearby players', '/msgtoggle — toggle private messages', '/day & /night — time control', '/gc & /motd — server info', '/kit Hero', '8 homes · 10 auction slots · 9 bases', 'Salary: 300 coins', '+ all Guardion perks'],
                ],
            ],
            [
                'slug' => 'squid', 'name' => '🎣 Squid 🎣', 'icon' => 'fas fa-water', 'color' => '#f59e0b',
                'old' => '145₽', 'price' => '80₽', 'featured' => true, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Squid и цветной текст в чате', '/invsee — просмотр инвентаря игрока', '/setwarp — установка собственного варпа', '/repair all — починить все вещи', '/wb и /hat — верстак и предмет на голову', '/kick и /socialspy — модерация (25%)', '/squidmsg и /salary — уникальные бонусы', '25 точек дома · 24 слота аукциона · 15 баз', 'Бонус: 500 коинов', '+ все возможности Hero'],
                    'en' => ['Squid prefix & colored chat', '/invsee — inspect player inventory', '/setwarp — set public warp', '/repair all — repair everything', '/wb & /hat — workbench & hat', '/kick & /socialspy — 25% mod access', '/squidmsg & /salary', '25 homes · 24 auction slots · 15 bases', 'Bonus: 500 coins', '+ all Hero perks'],
                ],
            ],
            [
                'slug' => 'ghast', 'name' => '🔥 Ghast 🔥', 'icon' => 'fas fa-fire-flame-curved', 'color' => '#94a3b8',
                'old' => '239₽', 'price' => '131₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Ghast в чате и табе', '/tempban и /tempmute — временные наказания', '/nick — смена отображаемого ника', 'Проверка читеров (по согласию)', '/bc — объявление от имени сервера', '/kittycannon — пушка с котами', '/kit Ghast — набор привилегии', '15 точек дома · 30 слотов аукциона · 20 баз', 'Зарплата: 50 коинов · Бонус: 780 коинов', '+ все возможности Squid'],
                    'en' => ['Ghast prefix in chat & tab', '/tempban & /tempmute', '/nick — change display nickname', 'Cheat checks (with consent)', '/bc — server broadcast', '/kittycannon', '/kit Ghast', '15 homes · 30 auction slots · 20 bases', 'Salary: 50 coins · Bonus: 780 coins', '+ all Squid perks'],
                ],
            ],
            [
                'slug' => 'aspid', 'name' => '☠ Aspid ☠', 'icon' => 'fas fa-skull', 'color' => '#4ade80',
                'old' => '479₽', 'price' => '263₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Aspid + чат без ограничений', '/tempban x3 и /tempmute x3', '/unban и /unmute — снятие наказаний', '/seen, /mutelist, /ping — аналитика игроков', '/aspidmsg и /super — секретный сюрприз', '/kit Aspid + максимальная /salary', '40 точек дома · 60 слотов аукциона · 30 баз', 'Доступ к наказаниям 50%', 'Зарплата: 100 коинов · Бонус: 1000 коинов', '+ все возможности Ghast'],
                    'en' => ['Aspid prefix + no chat cooldowns', '/tempban x3 & /tempmute x3', '/unban & /unmute', '/seen, /mutelist, /ping', '/aspidmsg & /super secret perk', '/kit Aspid + max /salary', '40 homes · 60 auction slots · 30 bases', '50% moderation access', 'Salary: 100 coins · Bonus: 1000 coins', '+ all Ghast perks'],
                ],
            ],
            [
                'slug' => 'griefer', 'name' => '🪓 Griefer 🪓', 'icon' => 'fas fa-bomb', 'color' => '#fb923c',
                'old' => '646₽', 'price' => '355₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Griefer в чате и табе', '/ec — просмотр чужого эндер-сундука', '/back — возврат на место смерти', '/bal и /banlist — баланс и бан-лист', 'Бан читеров (с проверкой) + оффлайн-наказания', '/tempban x5 и /tempmute x5', '/bcw, /expgive, /disposal, /griefermsg', 'Связь с Администрацией', '200 точек дома · 160 слотов аукциона · 50 баз', 'Бонус: 1500 коинов · + все возможности Aspid'],
                    'en' => ['Griefer prefix in chat & tab', '/ec — inspect others\' ender chest', '/back — return to death location', '/bal & /banlist', 'Ban cheaters (with check) + offline punishments', '/tempban x5 & /tempmute x5', '/bcw, /expgive, /disposal, /griefermsg', 'Staff contact channel', '200 homes · 160 auction slots · 50 bases', 'Bonus: 1500 coins · + all Aspid perks'],
                ],
            ],
            [
                'slug' => 'warden', 'name' => '۞ Warden ۞', 'icon' => 'fas fa-dragon', 'color' => '#ef4444',
                'old' => '995₽', 'price' => '547₽', 'featured' => false, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Warden + полный иммунитет от банов игроков', 'Бан читеров БЕЗ проверки и по видео', 'Нет задержек на /kick /tempmute /bc /setwarp', '/moneygive — выдача игровой валюты', 'Острота VI и Сила VI в /kit Warden', 'Прямой контакт с Администрацией', '580 точек дома · 380 слотов аукциона · 100 баз', 'Бонус: 3500 коинов', '+ все возможности Griefer'],
                    'en' => ['Warden prefix + full player ban immunity', 'Ban cheaters without check & via video', 'Zero cooldown on /kick /tempmute /bc /setwarp', '/moneygive — grant currency', 'Sharpness VI & Power VI in /kit Warden', 'Direct Admin contact', '580 homes · 380 auction slots · 100 bases', 'Bonus: 3500 coins', '+ all Griefer perks'],
                ],
            ],
            [
                'slug' => 'hermes', 'name' => '🍖 Hermes 🍖', 'icon' => 'fas fa-crown', 'color' => '#fde047',
                'old' => '1556₽', 'price' => '856₽', 'featured' => true, 'hidden' => false, 'shop_url' => '',
                'perks' => [
                    'ru' => ['Префикс Hermes + АБСОЛЮТНЫЙ ИММУНИТЕТ', 'Нет задержек на ВСЕ команды сервера', '/ban и /mute НАВСЕГДА + /tempban x10', '/clearchat — очистка чата всего сервера', '/nick для других игроков, /away, /describe', 'Наказать может только Главная Администрация', '∞ точек дома · ∞ слотов аукциона · ∞ баз', 'Бонус: 6500 коинов', '+ все возможности Warden'],
                    'en' => ['Hermes prefix + ABSOLUTE IMMUNITY', 'Zero cooldowns on ALL commands', 'Permanent /ban & /mute + /tempban x10', '/clearchat — clear global chat', '/nick for others, /away, /describe', 'Only Head Administration can punish', '∞ homes · ∞ auction slots · ∞ bases', 'Bonus: 6500 coins', '+ all Warden perks'],
                ],
            ],
        ],
        'vanilla' => [],
    ],

    'votes' => [
        'reward' => [
            'ru' => 'За каждый голос — 100 игровой валюты на ваш баланс',
            'en' => 'Earn 100 in-game currency on your balance for every vote',
        ],
        'sites' => [
            ['title' => 'MinecraftRating', 'icon' => 'fas fa-chart-line', 'url' => 'https://minecraftrating.ru/server/kindred/', 'desc' => ['ru' => 'Топовый мониторинг с огромной аудиторией. Голосуй каждые 24 часа.', 'en' => 'Top server list with a massive audience. Vote every 24 hours.']],
            ['title' => 'HotMC',           'icon' => 'fas fa-fire',       'url' => 'https://hotmc.ru/minecraft-server-287454',   'desc' => ['ru' => 'Популярный рейтинг среди русскоязычных игроков Minecraft.', 'en' => 'Popular server list among Russian-speaking Minecraft players.']],
            ['title' => 'Top-Minecrafter', 'icon' => 'fas fa-trophy',     'url' => 'https://top-minecrafter.com/server/kindred/','desc' => ['ru' => 'Активное комьюнити и честный рейтинг игровых проектов.', 'en' => 'Active community and transparent server rankings.']],
            ['title' => 'MineServ',        'icon' => 'fas fa-server',     'url' => 'https://mineserv.top/kindred',               'desc' => ['ru' => 'Надёжный мониторинг с проверкой онлайна в реальном времени.', 'en' => 'Reliable monitoring with real-time uptime tracking.']],
        ],
    ],

    'faq' => [
        'start' => [
            'icon' => 'fas fa-rocket',
            'title' => ['ru' => 'Начало игры', 'en' => 'Getting Started'],
            'items' => [
                ['q' => ['ru' => 'Как зайти на сервер KindRed?', 'en' => 'How do I join KindRed?'], 'a' => ['ru' => 'Запустите Minecraft 1.16.5 (лобби) или 1.21.1 (режимы), откройте «Сетевая игра» → «Прямое подключение» и введите IP: kindred.imba.land. Лицензия не требуется.', 'en' => 'Launch Minecraft 1.16.5 (lobby) or 1.21.1 (modes), open Multiplayer → Direct Connect, and enter kindred.imba.land. Both premium and offline accounts are welcome.']],
                ['q' => ['ru' => 'Какой IP и порт у сервера?', 'en' => 'What is the server IP and port?'], 'a' => ['ru' => 'Основной адрес: kindred.imba.land (стандартный порт 25565 вводить не нужно). Прокси Velocity автоматически направит вас в лобби.', 'en' => 'Address: kindred.imba.land (default port 25565). Velocity proxy routes you straight to the lobby.']],
                ['q' => ['ru' => 'Как выбрать режим Vanilla RPG или Anarchy?', 'en' => 'How do I switch between Vanilla RPG and Anarchy?'], 'a' => ['ru' => 'В лобби кликните по NPC нужного режима или введите /server vanilla либо /server anarchy.', 'en' => 'Click the mode NPC in the lobby or run /server vanilla or /server anarchy.']],
            ],
        ],
        'tech' => [
            'icon' => 'fas fa-screwdriver-wrench',
            'title' => ['ru' => 'Техподдержка', 'en' => 'Tech Support'],
            'items' => [
                ['q' => ['ru' => 'Не заходит на сервер или ошибка Timed Out', 'en' => 'Cannot connect or "Timed Out" error'], 'a' => ['ru' => 'Проверьте версию клиента (1.16.5 / 1.21.1), отключите VPN/прокси, убедитесь в правильности IP kindred.imba.land и проверьте статус сервера в шапке сайта.', 'en' => 'Verify client version (1.16.5 / 1.21.1), disable VPN/proxy, check IP kindred.imba.land and verify online status in the navbar.']],
                ['q' => ['ru' => 'Какие моды разрешены на сервере?', 'en' => 'Which client mods are allowed?'], 'a' => ['ru' => 'Разрешены моды оптимизации (Sodium, Lithium, Iris, OptiFine), HUD-моды и мини-карты без радара игроков/пещер. Любые читы, X-Ray, макросы и автокликеры строго запрещены.', 'en' => 'Optimization mods (Sodium, Iris, OptiFine), HUD mods and radar-free minimaps are allowed. Cheats, X-Ray, macros and autoclickers are strictly prohibited.']],
            ],
        ],
        'donate' => [
            'icon' => 'fas fa-gem',
            'title' => ['ru' => 'Донат и покупки', 'en' => 'Donations & Store'],
            'items' => [
                ['q' => ['ru' => 'Как активировать скидку и получить привилегию?', 'en' => 'How do I use the promo code and receive my rank?'], 'a' => ['ru' => 'Перейдите на shop.kindredd.ru, укажите свой точный никнейм, выберите привилегию и введите промокод Nox1S2602 (скидка 45%). Выдача происходит автоматически за 1–5 минут.', 'en' => 'Visit shop.kindredd.ru, enter your exact username, pick a rank and apply code Nox1S2602 for 45% off. Ranks arrive automatically within 1–5 minutes.']],
                ['q' => ['ru' => 'Сохраняются ли привилегии после вайпа?', 'en' => 'Do ranks stay after map wipes?'], 'a' => ['ru' => 'Да! Все купленные навсегда привилегии привязаны к вашему аккаунту и полностью сохраняются после вайпов.', 'en' => 'Yes! Permanent ranks are bound to your account and persist across all map wipes.']],
            ],
        ],
        'account' => [
            'icon' => 'fas fa-user-shield',
            'title' => ['ru' => 'Аккаунт и защита', 'en' => 'Account & Security'],
            'items' => [
                ['q' => ['ru' => 'Что делать, если забыл пароль или получил бан?', 'en' => 'Forgot password or got banned — what next?'], 'a' => ['ru' => 'Откройте тикет в нашем официальном Discord-сервере, приложив скриншоты игры или чек покупки для подтверждения владения аккаунтом.', 'en' => 'Open a support ticket on our official Discord server with screenshots or payment receipts to verify ownership or appeal a ban.']],
            ],
        ],
        'other' => [
            'icon' => 'fas fa-compass',
            'title' => ['ru' => 'Прочее', 'en' => 'Miscellaneous'],
            'items' => [
                ['q' => ['ru' => 'Как попасть в команду проекта или предложить идею?', 'en' => 'How to apply for staff or suggest an idea?'], 'a' => ['ru' => 'Наборы в модерацию (16+, знание правил, микрофон) и канал #предложения находятся в нашем Discord-сообществе.', 'en' => 'Staff applications (16+, clean record, microphone) and the #suggestions channel are available on our Discord server.']],
            ],
        ],
    ],

    'rules' => [
        'anarchy' => [
            'title'    => ['ru' => 'Правила Anarchy', 'en' => 'Anarchy Rules'],
            'subtitle' => ['ru' => 'Полная свобода действий — действуют только базовые сетевые ограничения', 'en' => 'Total gameplay freedom — only core network restrictions apply'],
            'hero'     => [
                'title' => ['ru' => 'Территория полной анархии', 'en' => 'Pure Anarchy Territory'],
                'desc'  => ['ru' => 'Гриферство, рейды баз, ловушки, обман и PvP разрешены везде и без ограничений. Администрация не вмешивается в игровые войны и не возвращает потерянные ресурсы.', 'en' => 'Griefing, raiding, traps, deception and PvP are allowed everywhere. Staff never interfere in player wars or restore raided items.'],
                'stamp' => 'NO RULES',
            ],
            'sections' => [
                'network' => [
                    'nav' => ['ru' => 'Сетевые запреты', 'en' => 'Network Bans'],
                    'icon' => 'fas fa-shield-halved',
                    'title' => ['ru' => 'Базовые ограничения (для всех режимов)', 'en' => 'Network-wide Restrictions'],
                    'items' => [
                        ['text' => ['ru' => 'Запрещён доксинг — сбор и публикация личных данных игроков без их согласия.', 'en' => 'Doxxing (collecting or sharing personal info without consent) is strictly forbidden.'], 'punish' => ['ru' => 'Перманентный бан', 'en' => 'Permanent Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещены намеренные краши сервера, DDoS и лаг-машины.', 'en' => 'Intentional server crashes, DDoS attacks and lag machines are prohibited.'], 'punish' => ['ru' => 'Перманентный бан по IP', 'en' => 'Permanent IP Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещено использование дюпов (дублирование ресурсов и валюты).', 'en' => 'Exploiting duplication glitches (items, currency) is forbidden.'], 'punish' => ['ru' => 'Перманентный бан + вайп', 'en' => 'Permanent Ban & Wipe'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещены читы, макросы, автокликеры и X-Ray. Отказ от проверки ПК = признание вины.', 'en' => 'Cheats, macros, autoclickers and X-Ray are forbidden. Refusing a PC check equals guilt.'], 'punish' => ['ru' => 'Бан 30–150 дней', 'en' => '30–150 Day Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещена реклама сторонних серверов и спам в глобальном чате.', 'en' => 'Advertising third-party servers and global spam are prohibited.'], 'punish' => ['ru' => 'Перманентный бан', 'en' => 'Permanent Ban'], 'type' => 'ban'],
                    ],
                ],
                'allowed' => [
                    'nav' => ['ru' => 'Что разрешено', 'en' => 'Allowed'],
                    'icon' => 'fas fa-skull-crossbones',
                    'title' => ['ru' => 'На Anarchy официально разрешено', 'en' => 'Officially Allowed on Anarchy'],
                    'items' => [
                        ['text' => ['ru' => 'Гриферство и полное разрушение чужих баз', 'en' => 'Griefing and raiding player bases'], 'punish' => ['ru' => 'РАЗРЕШЕНО', 'en' => 'ALLOWED'], 'type' => 'allow'],
                        ['text' => ['ru' => 'Убийства, засады и PvP в любой точке мира', 'en' => 'PvP and ambushes anywhere in the world'], 'punish' => ['ru' => 'РАЗРЕШЕНО', 'en' => 'ALLOWED'], 'type' => 'allow'],
                        ['text' => ['ru' => 'Кража ресурсов, шпионаж внутри кланов и ловушки', 'en' => 'Stealing items, clan espionage and traps'], 'punish' => ['ru' => 'РАЗРЕШЕНО', 'en' => 'ALLOWED'], 'type' => 'allow'],
                    ],
                ],
            ],
        ],
        'vanilla' => [
            'title'    => ['ru' => 'Правила Vanilla RPG', 'en' => 'Vanilla RPG Rules'],
            'subtitle' => ['ru' => 'Честное выживание, уважение к постройкам и комфортная атмосфера', 'en' => 'Fair survival, build protection and respectful community play'],
            'sections' => [
                'general' => [
                    'nav' => ['ru' => 'Общие', 'en' => 'General'],
                    'icon' => 'fas fa-globe',
                    'title' => ['ru' => '1. Общие правила', 'en' => '1. General Rules'],
                    'items' => [
                        ['text' => ['ru' => 'Незнание правил не освобождает от ответственности. Вход на сервер означает полное согласие со сводом правил.', 'en' => 'Ignorance of the rules does not exempt you from responsibility.']],
                        ['text' => ['ru' => 'Запрещено любое стороннее ПО, читы, X-Ray, макросы. Выход с сервера во время проверки = признание вины.', 'en' => 'Cheats, X-Ray and macros are forbidden. Leaving during a check counts as guilt.'], 'punish' => ['ru' => 'Бан 30–150 дней', 'en' => '30–150 Day Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещено использование дюпов и критических багов экономики.', 'en' => 'Exploiting duplication glitches or economy bugs is forbidden.'], 'punish' => ['ru' => 'Перманентный бан + обнуление', 'en' => 'Permanent Ban & Wipe'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещены лаг-машины и намеренная дестабилизация ТПС сервера.', 'en' => 'Lag machines and intentional TPS degradation are prohibited.'], 'punish' => ['ru' => 'Перманентный бан + IP', 'en' => 'Permanent IP Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Запрещён доксинг и деанонимизация игроков.', 'en' => 'Doxxing or sharing private player data is strictly prohibited.'], 'punish' => ['ru' => 'Перманентный бан', 'en' => 'Permanent Ban'], 'type' => 'ban'],
                    ],
                ],
                'gameplay' => [
                    'nav' => ['ru' => 'Выживание', 'en' => 'Gameplay'],
                    'icon' => 'fas fa-leaf',
                    'title' => ['ru' => '2. Игровой процесс и постройки', 'en' => '2. Gameplay & Builds'],
                    'items' => [
                        ['text' => ['ru' => 'Гриферство чужих построек и территорий запрещено в любой форме.', 'en' => 'Griefing player builds or territories is forbidden in any form.'], 'punish' => ['ru' => 'Бан 1–3 дня', 'en' => '1–3 Day Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Воровство ресурсов из чужих сундуков и обман при торговле (скам) строго запрещены.', 'en' => 'Stealing from chests and trade scamming are strictly prohibited.'], 'punish' => ['ru' => 'Бан + возврат ресурсов', 'en' => 'Ban & Rollback'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Злоупотребление правами особых ролей (мэры, ивентеры) ради личной выгоды запрещено.', 'en' => 'Abusing special community roles (mayors, event hosts) is prohibited.'], 'punish' => ['ru' => 'Снятие роли', 'en' => 'Role Removal'], 'type' => 'warn'],
                    ],
                ],
                'account' => [
                    'nav' => ['ru' => 'Аккаунт', 'en' => 'Account'],
                    'icon' => 'fas fa-user-lock',
                    'title' => ['ru' => '3. Аккаунт и твинки', 'en' => '3. Account Security'],
                    'items' => [
                        ['text' => ['ru' => 'Передача и продажа аккаунтов или ресурсов за реальные деньги (RMT) запрещены.', 'en' => 'Account sharing and real-money trading (RMT) are prohibited.'], 'punish' => ['ru' => 'Перманентный бан', 'en' => 'Permanent Ban'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Создание твинк-аккаунтов для обхода активного бана или мута запрещено.', 'en' => 'Using alt accounts to bypass active bans or mutes is prohibited.'], 'punish' => ['ru' => 'Перманентный бан твинка + 48ч основе', 'en' => 'Permaban Alt + 48h Main'], 'type' => 'ban'],
                        ['text' => ['ru' => 'Никнейм не должен содержать оскорблений, рекламы или запрещённой символики.', 'en' => 'Usernames must not contain slurs, ads or banned symbols.'], 'punish' => ['ru' => 'Перманентный бан', 'en' => 'Permanent Ban'], 'type' => 'ban'],
                    ],
                ],
                'chat' => [
                    'nav' => ['ru' => 'Чат и войс', 'en' => 'Chat & Voice'],
                    'icon' => 'fas fa-comments',
                    'title' => ['ru' => '4. Общение в чате и голосовом канале', 'en' => '4. Text & Voice Chat'],
                    'items' => [
                        ['text' => ['ru' => 'Флуд, капс, оскорбления и попрошайничество.', 'en' => 'Flooding, excessive caps, insults and begging.'], 'punish' => ['ru' => 'Мут 10–20 минут', 'en' => '10–20m Mute'], 'type' => 'mute'],
                        ['text' => ['ru' => 'Обсуждение политики и межнациональные конфликты.', 'en' => 'Political discussions and hate speech.'], 'punish' => ['ru' => 'Мут от 60 мин до перманентного', 'en' => '60m to Permanent Mute'], 'type' => 'mute'],
                        ['text' => ['ru' => 'Слова и символика, нарушающие правила Twitch.', 'en' => 'Twitch-banned slurs and symbols are prohibited.'], 'punish' => ['ru' => 'Мут от 3 дней', 'en' => '3+ Day Mute'], 'type' => 'mute'],
                        ['text' => ['ru' => 'Выдача себя за администрацию или обман персонала.', 'en' => 'Impersonating or deceiving server staff.'], 'punish' => ['ru' => 'Мут 3ч / Бан до 24ч', 'en' => '3h Mute / 24h Ban'], 'type' => 'ban'],
                    ],
                ],
            ],
            'warning' => ['ru' => 'Администрация оставляет за собой право выбирать меру пресечения в зависимости от контекста и систематичности нарушений.', 'en' => 'Administration reserves the right to adjust punishments depending on context and repeat offenses.'],
        ],
    ],

    'legal' => [
        'privacy' => [
            'title'    => ['ru' => 'Политика конфиденциальности', 'en' => 'Privacy Policy'],
            'subtitle' => ['ru' => 'Прозрачные правила сбора и защиты данных игроков KindRed', 'en' => 'How KindRed collects, processes and protects player data'],
            'updated'  => ['ru' => 'Редакция от 9 июля 2026 г.', 'en' => 'Effective July 9, 2026'],
            'blocks'   => [
                ['icon' => 'fas fa-circle-info', 'title' => ['ru' => '1. Общие положения', 'en' => '1. General Overview'], 'text' => ['ru' => 'Используя сайт kindredd.ru, игровые серверы kindred.imba.land и официальные сообщества KindRed, вы принимаете условия настоящей Политики.', 'en' => 'By using kindredd.ru, kindred.imba.land game servers and official KindRed channels, you agree to this Privacy Policy.']],
                ['icon' => 'fas fa-database', 'title' => ['ru' => '2. Собираемые данные', 'en' => '2. Collected Information'], 'list' => ['ru' => ['Игровой никнейм, UUID и технический IP-адрес сессии', 'Журналы игровых событий и сообщений чата для модерации', 'Технические cookies (язык интерфейса и согласие)', 'Статус транзакций от платёжных шлюзов (данные банковских карт мы НЕ храним)'], 'en' => ['Minecraft username, UUID and connection IP address', 'Gameplay and chat logs for moderation and anti-cheat', 'Functional cookies (language and consent)', 'Transaction status from payment gateways (card details are NEVER stored)']]],
                ['icon' => 'fas fa-lock', 'title' => ['ru' => '3. Безопасность и контакты', 'en' => '3. Security & Contacts'], 'text' => ['ru' => 'Соединения защищены TLS-шифрованием. Игровые логи хранятся до 90 суток, логи чата — до 30 суток. Запросы по данным: kind2602red@gmail.com.', 'en' => 'Connections use TLS encryption. Gameplay logs are kept up to 90 days; chat logs up to 30 days. Contact: kind2602red@gmail.com.']],
            ],
        ],
        'terms' => [
            'title'    => ['ru' => 'Пользовательское соглашение', 'en' => 'Terms of Service'],
            'subtitle' => ['ru' => 'Публичная оферта и правила пользования сервисами KindRed', 'en' => 'Public terms governing access to KindRed servers and store'],
            'updated'  => ['ru' => 'Редакция от 9 июля 2026 г.', 'en' => 'Effective July 9, 2026'],
            'blocks'   => [
                ['icon' => 'fas fa-file-signature', 'title' => ['ru' => '1. Предмет соглашения', 'en' => '1. Acceptance of Terms'], 'text' => ['ru' => 'Доступ к серверам KindRed предоставляется «как есть» (as is). Вход на сервер подтверждает согласие с Правилами выбранного режима.', 'en' => 'Access to KindRed servers is provided "as is". Joining confirms your acceptance of our Server Rules.']],
                ['icon' => 'fas fa-gem', 'title' => ['ru' => '2. Донат и возврат средств', 'en' => '2. Donations & Refunds'], 'text' => ['ru' => 'Покупка привилегий на shop.kindredd.ru является добровольным пожертвованием. Возврат не производится после активации, кроме сбоев выдачи по вине Администрации в течение 14 дней. Привилегии «Навсегда» сохраняются после вайпов.', 'en' => 'Purchases on shop.kindredd.ru are voluntary donations and non-refundable once delivered, unless caused by our error within 14 days. Lifetime ranks persist across wipes.']],
                ['icon' => 'fas fa-scale-balanced', 'title' => ['ru' => '3. Правообладатели и связь', 'en' => '3. Disclaimer & Contact'], 'text' => ['ru' => 'KindRed не связан с Mojang AB или Microsoft. Контакты: kind2602red@gmail.com.', 'en' => 'KindRed is not affiliated with Mojang AB or Microsoft. Contact: kind2602red@gmail.com.']],
            ],
        ],
    ],

    'audit' => [],
];

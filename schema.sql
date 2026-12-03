CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    photo TEXT NOT NULL,
    category TEXT NOT NULL,
    origin TEXT NOT NULL,
    weight INTEGER NOT NULL,
    temperature INTEGER NOT NULL,
    steeping TEXT NOT NULL,
    price INTEGER NOT NULL CHECK (price > 0),
    stock INTEGER NOT NULL CHECK (stock >= 0),
    summary TEXT NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS shopping_list (
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products(id),
    PRIMARY KEY (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS feedback (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products
    (id, name, photo, category, origin, weight, temperature, steeping, price, stock, summary, description)
VALUES
    (1, 'Сэнтя', 'sencha', 'Зелёный чай', 'Япония', 50, 75, '1–2 мин', 540, 18,
     'Свежий травянистый вкус с лёгкой терпкостью.',
     'Тонкие листья дают светлый настой с ароматом свежей травы. Начните с короткого заваривания при 75 °C. Так вкус получится мягче и сохранит лёгкую сладость.'),
    (2, 'Эрл Грей', 'earl', 'Чёрный чай', 'Шри-Ланка', 50, 95, '3–4 мин', 380, 24,
     'Крепкий чёрный чай с ароматом бергамота.',
     'Основа купажа — цейлонский чёрный чай. Бергамот даёт цитрусовый аромат, который чувствуется и в горячем, и в остывшем настое. Можно пить с молоком.'),
    (3, 'Молочный улун', 'oolong', 'Улун', 'Китай', 50, 85, '2–3 мин', 620, 12,
     'Мягкий настой со сливочным ароматом.',
     'Листья скручены в плотные шарики и постепенно раскрываются в воде. Первый настой получается лёгким, со сливочным ароматом, а при повторном заваривании заметнее цветочные ноты.'),
    (4, 'Красный ройбуш', 'rooibos', 'Травяной напиток', 'ЮАР', 50, 95, '5–7 мин', 420, 16,
     'Сладковатый медный настой без кофеина.',
     'Из тонких красных побегов аспалатуса получается настой с древесными и медовыми нотами. Ройбуш можно заваривать дольше чая и подавать горячим или со льдом.')
ON CONFLICT(id) DO NOTHING;

<?php
include 'config.php';

$products = [
    ['name' => 'Golden Dragon Pet', 'description' => 'Legendary golden dragon pet from Adopt Me with amazing abilities and animations.', 'price' => 149.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Neon Pink Cat', 'description' => 'Beautiful neon pink cat pet with glowing effects from Adopt Me.', 'price' => 89.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Rare', 'stock' => 10],
    ['name' => 'Albino Monkey', 'description' => 'Rare albino monkey pet from Adopt Me, very sought after.', 'price' => 199.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Mythical', 'stock' => 3],
    ['name' => 'Diamond Queen Bee', 'description' => 'Diamond queen bee pet from Adopt Me with royal appearance.', 'price' => 249.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Mythical', 'stock' => 2],
    ['name' => 'Shadow Dragon', 'description' => 'Dark shadow dragon from Pet Simulator X with powerful stats.', 'price' => 399.99, 'category' => 'Pets', 'game' => 'Pet Simulator X', 'rarity' => 'Mythical', 'stock' => 2],
    ['name' => 'Rainbow Cat', 'description' => 'Beautiful rainbow cat that changes colors constantly.', 'price' => 79.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Epic', 'stock' => 8],
    ['name' => 'Frost Wolf', 'description' => 'Ice wolf pet from Blox Fruits with freezing abilities.', 'price' => 159.99, 'category' => 'Pets', 'game' => 'Blox Fruits', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Ghost Dragon', 'description' => 'Spectral ghost dragon with ethereal appearance.', 'price' => 299.99, 'category' => 'Pets', 'game' => 'Pet Simulator X', 'rarity' => 'Mythical', 'stock' => 3],
    ['name' => 'Baby Shark', 'description' => 'Cute baby shark pet from Adopt Me.', 'price' => 45.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Rare', 'stock' => 15],
    ['name' => 'Mercury Pet', 'description' => 'Shiny mercury pet that changes shape in Pet Simulator X.', 'price' => 189.99, 'category' => 'Pets', 'game' => 'Pet Simulator X', 'rarity' => 'Legendary', 'stock' => 6],
    ['name' => 'Brainrot Pumpkin', 'description' => 'Limited edition brainrot pumpkin from popular Roblox events.', 'price' => 25.99, 'category' => 'Brainrot', 'game' => 'Events', 'rarity' => 'Rare', 'stock' => 20],
    ['name' => 'Skibidi Toilet', 'description' => 'Rare skibidi toilet collectible item from brainrot collection.', 'price' => 15.99, 'category' => 'Brainrot', 'game' => 'Collectibles', 'rarity' => 'Common', 'stock' => 50],
    ['name' => 'Rizzler Bear', 'description' => 'Popular rizzler bear from brainrot series.', 'price' => 19.99, 'category' => 'Brainrot', 'game' => 'Collectibles', 'rarity' => 'Common', 'stock' => 45],
    ['name' => 'Sigma Face', 'description' => 'Rare sigma face expression item.', 'price' => 35.99, 'category' => 'Brainrot', 'game' => 'Collectibles', 'rarity' => 'Rare', 'stock' => 25],
    ['name' => 'Gigachad Figure', 'description' => 'Collectible gigachad figure from brainrot collection.', 'price' => 42.99, 'category' => 'Brainrot', 'game' => 'Collectibles', 'rarity' => 'Epic', 'stock' => 15],
    ['name' => 'Among Us Character', 'description' => 'Classic Among Us character in various colors.', 'price' => 9.99, 'category' => 'Brainrot', 'game' => 'Collectibles', 'rarity' => 'Common', 'stock' => 100],
    ['name' => 'Poppy Playtime', 'description' => 'Huggy Wuggy from Poppy Playtime game.', 'price' => 28.99, 'category' => 'Brainrot', 'game' => 'Poppy Playtime', 'rarity' => 'Rare', 'stock' => 30],
    ['name' => 'Demon Soul Blade', 'description' => 'High-level demon soul blade from Blox Fruits.', 'price' => 599.99, 'category' => 'Items', 'game' => 'Blox Fruits', 'rarity' => 'Mythical', 'stock' => 1],
    ['name' => 'Godly Peria Peria', 'description' => 'Ultimate peria peria fruit from Blox Fruits.', 'price' => 899.99, 'category' => 'Items', 'game' => 'Blox Fruits', 'rarity' => 'Mythical', 'stock' => 1],
    ['name' => 'Dragon Talisman', 'description' => 'Powerful dragon talisman from Blox Fruits.', 'price' => 349.99, 'category' => 'Items', 'game' => 'Blox Fruits', 'rarity' => 'Legendary', 'stock' => 3],
    ['name' => 'Hollow Purple', 'description' => 'Rare cursed technique scroll from Project: Cursed.', 'price' => 179.99, 'category' => 'Items', 'game' => 'Project: Cursed', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Infinity Gauntlet', 'description' => 'All-powerful infinity gauntlet from Avengers sim.', 'price' => 249.99, 'category' => 'Items', 'game' => 'Super Hero Simulator', 'rarity' => 'Mythical', 'stock' => 2],
    ['name' => 'Banish Sword', 'description' => 'Legendary banish sword from Blade Ball.', 'price' => 129.99, 'category' => 'Items', 'game' => 'Blade Ball', 'rarity' => 'Legendary', 'stock' => 4],
    ['name' => 'Gale Blade', 'description' => 'Epic gale blade weapon from various RPGs.', 'price' => 89.99, 'category' => 'Items', 'game' => 'RPG Games', 'rarity' => 'Epic', 'stock' => 8],
    ['name' => 'Phoenix Feather', 'description' => 'Rare phoenix feather from magical games.', 'price' => 65.99, 'category' => 'Items', 'game' => 'Magic Games', 'rarity' => 'Rare', 'stock' => 12],
    ['name' => 'VIP Gamepass', 'description' => 'Exclusive VIP gamepass for premium features.', 'price' => 49.99, 'category' => 'Gamepasses', 'game' => 'Universal', 'rarity' => 'Rare', 'stock' => 999],
    ['name' => 'Speed Boost Gamepass', 'description' => 'Permanent speed boost gamepass.', 'price' => 24.99, 'category' => 'Gamepasses', 'game' => 'Universal', 'rarity' => 'Common', 'stock' => 999],
    ['name' => 'Pets Got Talent Gamepass', 'description' => 'Access to Pets Got Talent game.', 'price' => 199.99, 'category' => 'Gamepasses', 'game' => 'Adopt Me', 'rarity' => 'Epic', 'stock' => 100],
    ['name' => 'Private Server', 'description' => 'Your own private server access.', 'price' => 349.99, 'category' => 'Gamepasses', 'game' => 'Universal', 'rarity' => 'Legendary', 'stock' => 50],
    ['name' => '1 Million Robux', 'description' => '1,000,000 Robux for your account.', 'price' => 2999.99, 'category' => 'Currency', 'game' => 'Robux', 'rarity' => 'Mythical', 'stock' => 10],
    ['name' => '500K Robux', 'description' => '500,000 Robux for your account.', 'price' => 1599.99, 'category' => 'Currency', 'game' => 'Robux', 'rarity' => 'Legendary', 'stock' => 20],
    ['name' => '100K Robux', 'description' => '100,000 Robux for your account.', 'price' => 349.99, 'category' => 'Currency', 'game' => 'Robux', 'rarity' => 'Epic', 'stock' => 50],
    ['name' => 'Max Level Account', 'description' => 'Fully maxed account with best stats.', 'price' => 799.99, 'category' => 'Accounts', 'game' => 'Blox Fruits', 'rarity' => 'Mythical', 'stock' => 3],
    ['name' => 'All Fruits Unlocked', 'description' => 'Blox Fruits account with all fruits.', 'price' => 599.99, 'category' => 'Accounts', 'game' => 'Blox Fruits', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Prestige 100 Account', 'description' => 'High prestige game account.', 'price' => 449.99, 'category' => 'Accounts', 'game' => 'Strongest Battlegrounds', 'rarity' => 'Legendary', 'stock' => 4],
    ['name' => 'Completed Pet Museum', 'description' => 'Adopt Me account with full pet museum.', 'price' => 549.99, 'category' => 'Accounts', 'game' => 'Adopt Me', 'rarity' => 'Legendary', 'stock' => 3],
    ['name' => 'Golden Kitty', 'description' => 'Rare golden kitty pet frompet games.', 'price' => 119.99, 'category' => 'Pets', 'game' => 'Pet Ranch Simulator', 'rarity' => 'Legendary', 'stock' => 7],
    ['name' => 'Crystal Unicorn', 'description' => 'Beautiful crystal unicorn with rainbow trail.', 'price' => 169.99, 'category' => 'Pets', 'game' => 'Fantasy Pets', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Mecha Shark', 'description' => 'Mechanical shark pet from sci-fi games.', 'price' => 139.99, 'category' => 'Pets', 'game' => 'Mecha City', 'rarity' => 'Epic', 'stock' => 8],
    ['name' => 'Ice Cream Pet', 'description' => 'Cute ice cream themed pet that gives buffs.', 'price' => 55.99, 'category' => 'Pets', 'game' => 'Pet Sim X', 'rarity' => 'Rare', 'stock' => 15],
    ['name' => 'Baby Deer', 'description' => 'Adorable baby deer pet from nature games.', 'price' => 39.99, 'category' => 'Pets', 'game' => 'Adopt Me', 'rarity' => 'Common', 'stock' => 25],
    ['name' => 'Charmander Evolution', 'description' => 'Charmander to Charizard evolution line.', 'price' => 75.99, 'category' => 'Pets', 'game' => 'Pokemon Brick Bronze', 'rarity' => 'Rare', 'stock' => 12],
    ['name' => 'Shiny Legendary Egg', 'description' => 'Hatching chance for shiny legendary pet.', 'price' => 89.99, 'category' => 'Items', 'game' => 'Pet Sim X', 'rarity' => 'Epic', 'stock' => 20],
    ['name' => 'Enchanted Sword', 'description' => 'Magic sword with enchantments from RPG games.', 'price' => 95.99, 'category' => 'Items', 'game' => 'Arena World', 'rarity' => 'Epic', 'stock' => 10],
    ['name' => 'Cursed Amulet', 'description' => 'Dark cursed amulet with mysterious powers.', 'price' => 145.99, 'category' => 'Items', 'game' => 'Murder Mystery 2', 'rarity' => 'Legendary', 'stock' => 6],
    ['name' => 'Limited Edition Crown', 'description' => 'Exclusive limited edition crown item.', 'price' => 299.99, 'category' => 'Items', 'game' => 'Royal Games', 'rarity' => 'Mythical', 'stock' => 2],
    ['name' => 'Turbo Car', 'description' => 'High-speed racing car from Driving Simulator.', 'price' => 185.99, 'category' => 'Items', 'game' => 'Driving Simulator', 'rarity' => 'Legendary', 'stock' => 5],
    ['name' => 'Mysterious Orb', 'description' => 'Unknown orb that grants random abilities.', 'price' => 59.99, 'category' => 'Items', 'game' => 'Mystery Box', 'rarity' => 'Rare', 'stock' => 18],
    ['name' => 'Ancient Artifact', 'description' => 'Very rare ancient artifact from treasure hunts.', 'price' => 215.99, 'category' => 'Items', 'game' => 'Treasure Hunt', 'rarity' => 'Mythical', 'stock' => 3],
    ['name' => 'Dark Matter', 'description' => 'Dangerous dark matter from space games.', 'price' => 125.99, 'category' => 'Items', 'game' => 'Space Exploration', 'rarity' => 'Epic', 'stock' => 8],
    ['name' => 'Celestial Wings', 'description' => 'Beautiful wings from the heavens.', 'price' => 195.99, 'category' => 'Items', 'game' => 'Angelic Games', 'rarity' => 'Legendary', 'stock' => 4]
];

foreach($products as $product) {
    $check = $conn->query("SELECT id FROM products WHERE name = '{$product['name']}'");
    if($check->num_rows == 0) {
        $conn->query("INSERT INTO products (name, description, price, category, game, rarity, stock) 
                      VALUES ('{$product['name']}', '{$product['description']}', {$product['price']}, '{$product['category']}', '{$product['game']}', '{$product['rarity']}', {$product['stock']})");
    }
}

echo "Products added successfully! Total: " . count($products);

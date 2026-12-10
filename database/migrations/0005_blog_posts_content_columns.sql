-- The blog was still the Handix template's hardcoded craft-store mockup
-- (6 fake "handmade pottery" articles, no real data). Adds the columns
-- a real post needs (excerpt for the list view, featured image, tags,
-- byline) and seeds 3 real articles matching the actual multi-category
-- brand (kitchen, fashion, home) instead of pottery/craft content.
ALTER TABLE blog_posts
    ADD COLUMN excerpt TEXT NOT NULL AFTER title,
    ADD COLUMN featured_image VARCHAR(255) NULL AFTER body,
    ADD COLUMN tags VARCHAR(190) NULL AFTER featured_image,
    ADD COLUMN author_name VARCHAR(190) NOT NULL DEFAULT 'The Grace Collections Team' AFTER tags;

INSERT INTO blog_posts (slug, title, excerpt, body, featured_image, tags, published_at) VALUES
(
    'kitchen-essentials-for-effortless-everyday-cooking',
    '5 Kitchen Essentials for Effortless Everyday Cooking',
    'A few well-chosen kitchen pieces can make everyday cooking faster, tidier and more enjoyable. Here are five we always recommend.',
    '<p>You do not need a kitchen full of gadgets to cook well - you need the right few pieces, used often. Here are five kitchen essentials worth making room for.</p><h2>1. A sharp, all-purpose knife</h2><p>One good knife, kept sharp, does more work than a whole drawer of dull ones. Look for a comfortable grip and a blade you can maintain easily.</p><h2>2. Stackable storage containers</h2><p>Keeping leftovers and dry goods in clear, stackable containers saves fridge and cupboard space, and makes it obvious what needs using up.</p><h2>3. A reliable non-stick pan</h2><p>For everyday cooking - eggs, vegetables, quick stir-fries - a good non-stick pan means less oil, easier cleanup, and fewer stuck-on messes.</p><h2>4. Measuring tools you will actually use</h2><p>Simple measuring cups and a digital scale take the guesswork out of baking and portioning, especially for anyone cooking for a family.</p><h2>5. A proper chopping board</h2><p>A sturdy board protects your knives and your worktop. Keep one for vegetables and a separate one for meat and fish.</p><p>Start with these five, and build the rest of your kitchen around what you actually use - not what looks good unused in a drawer.</p>',
    '/assets/images/post-1.jpg',
    'Kitchen,Cooking,Essentials',
    '2026-11-03 09:00:00'
),
(
    'building-a-versatile-capsule-wardrobe-for-every-season',
    'Building a Versatile Capsule Wardrobe for Every Season',
    'A capsule wardrobe is not about owning less for the sake of it - it is about owning pieces that actually work together, all year round.',
    '<p>A capsule wardrobe means fewer pieces, chosen so that most of them work with most of the others. Here is how to start building one.</p><h2>Start with neutral basics</h2><p>A few well-fitting neutral pieces - trousers, a blazer, a plain t-shirt - form the base that everything else is layered onto.</p><h2>Add two or three statement pieces</h2><p>One bold accessory or patterned piece can refresh several outfits without you needing to buy a whole new wardrobe each season.</p><h2>Think in layers, not seasons</h2><p>Instead of a separate wardrobe for every season, choose pieces that layer well, so the same top can work under a jumper in winter and alone in summer.</p><h2>Buy fewer, better pieces</h2><p>A capsule wardrobe tends to cost less over time: fewer impulse buys, more pieces that last, and less wasted space in the wardrobe.</p><p>The goal is not a minimal wardrobe for its own sake - it is a wardrobe where getting dressed in the morning is simple, because everything in it works.</p>',
    '/assets/images/post-2.jpg',
    'Fashion,Wardrobe,Style',
    '2026-11-10 09:00:00'
),
(
    'simple-ways-to-refresh-your-home-decor-on-a-budget',
    'Simple Ways to Refresh Your Home Decor on a Budget',
    'You do not need a full renovation to make a room feel new - small, well-placed changes go a long way.',
    '<p>Refreshing a room does not have to mean a big renovation. A few small, well-chosen changes can make a space feel new again.</p><h2>Change what is at eye level</h2><p>Cushions, throws and wall art sit at eye level and have an outsized effect on how a room feels - swapping just these can transform a space for very little cost.</p><h2>Bring in texture, not just colour</h2><p>A mix of textures - a woven basket, a soft throw, a ceramic vase - adds depth to a room without needing a full redecoration.</p><h2>Edit before you add</h2><p>Removing a few items that no longer suit the space often makes more visual difference than adding something new.</p><h2>Light it properly</h2><p>Warm, layered lighting - a floor lamp alongside the main light - makes a room feel considered rather than simply lit.</p><p>Small, deliberate changes, made one at a time, usually make a bigger difference than one expensive overhaul.</p>',
    '/assets/images/post-3.jpg',
    'Home,Decor,Budget',
    '2026-11-17 09:00:00'
);

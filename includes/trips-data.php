<?php
declare(strict_types=1);

function tftc_trips(): array
{
    return [
        'big-sur-highway-1' => [
            'slug' => 'big-sur-highway-1',
            'title' => 'Big Sur, slow on purpose',
            'location' => 'Central California',
            'days' => 3,
            'season' => 'Spring or fall',
            'miles' => '90 miles of coast',
            'theme' => 'coast',
            'hook' => 'The version of Highway 1 you actually remember: pullouts, one long lunch, and no racing the sunset.',
            'share' => 'We did Big Sur in three days and barely used the gas pedal.',
            'lede' => 'Most people treat Highway 1 like a commute with a view. This trip treats it like the destination. Three days, one stretch of coast, and enough slack in the schedule that a closed road or a long lunch does not ruin the chat.',
            'pack' => ['Layers, even in July', 'A real paper map as backup', 'Cash for state-park kiosks', 'Shoes you can get sandy'],
            'days_plan' => [
                [
                    'title' => 'Monterey to Pfeiffer',
                    'body' => 'Leave Monterey after breakfast, not at dawn. Stop at Bixby Bridge for the photo everyone expects, then keep going. Point Lobos if the lot is open; skip it if the line is a parade. Check into a cabin or camp near Pfeiffer Big Sur, walk the river path before dinner, and eat somewhere with a deck. The first night should feel like you arrived, not like you survived a drive.',
                ],
                [
                    'title' => 'One hike, one long table',
                    'body' => 'Pick a single trail and do it properly: Pfeiffer Falls, Buzzards Roost, or the bluff at Andrew Molera. Afternoon is for McWay Falls from the overlook only — do not scramble the closed beach. Late lunch at Nepenthe or a picnic you packed. The point of day two is that nobody asks “what’s next?” for at least three hours.',
                ],
                [
                    'title' => 'Elephant seals, then decide',
                    'body' => 'Roll south toward Piedras Blancas if the road is open. The seal rookery is louder and weirder than the photos. Hearst Castle is optional and crowded; the coastline back north is not. If a slide has the highway cut, turn it into a loop through the valley and call it part of the story. Big Sur always has a story.',
                ],
            ],
        ],
        'new-orleans-long-weekend' => [
            'slug' => 'new-orleans-long-weekend',
            'title' => 'New Orleans, off Bourbon after dark',
            'location' => 'Louisiana',
            'days' => 4,
            'season' => 'October–April',
            'miles' => 'Walkable core',
            'theme' => 'jazz',
            'hook' => 'A long weekend built around music, one dress-up dinner, and neighborhoods the group chat will actually ask about.',
            'share' => 'We spent four days in New Orleans and never needed a 2 a.m. daiquiri to have a story.',
            'lede' => 'New Orleans rewards people who pick a lane. This itinerary is music, food, and walking — not a scavenger hunt of every famous corner. Stay in the Marigny or Lower Garden District so the Quarter is a visit, not your bedroom.',
            'pack' => ['Broken-in walking shoes', 'One nicer outfit', 'A light rain jacket', 'Cash for tips and door covers'],
            'days_plan' => [
                [
                    'title' => 'Arrive and walk the Quarter like a local guest',
                    'body' => 'Drop bags and do a daylight loop: Jackson Square, the river, Chartres more than Bourbon. Café du Monde is a bit; the surrounding streets are the point. Dinner in the Marigny. Early night. Tomorrow is for ears.',
                ],
                [
                    'title' => 'Garden District, then Frenchmen',
                    'body' => 'Streetcar or a rideshare to the Garden District. Walk Prytania and the side streets, not just the mansion checklist. Afternoon po-boy, nap if you need it. After dark, Frenchmen Street: two rooms, not six. Stay for a full set. That is the photo that belongs in the chat.',
                ],
                [
                    'title' => 'One museum, one dress-up dinner',
                    'body' => 'Pick the WWII Museum or the Historic New Orleans Collection — not both. Leave air-conditioning time in the schedule. Book one reservation you dress for: Commander’s, Dooky Chase, or a smaller room a friend swore by. The rest of the eating can be counters and sidewalks.',
                ],
                [
                    'title' => 'Slow morning, then fly',
                    'body' => 'Beignets are optional. A long coffee and a last walk along the river is not. If your flight is late, add a second-line if one is happening, or just sit. New Orleans is better when you stop collecting it.',
                ],
            ],
        ],
        'tokyo-first-time' => [
            'slug' => 'tokyo-first-time',
            'title' => 'Tokyo, first time, no checklist panic',
            'location' => 'Japan',
            'days' => 5,
            'season' => 'Late March or November',
            'miles' => 'Suica + walking',
            'theme' => 'city',
            'hook' => 'Five days that trade “seeing everything” for neighborhoods you can describe when someone asks how it was.',
            'share' => 'First Tokyo trip. We did five neighborhoods properly instead of twenty badly.',
            'lede' => 'Tokyo is not hard. Trying to do Tokyo in one trip is hard. This plan gives you a home-base neighborhood, one day-trip option, and permission to eat the same ramen shop twice.',
            'pack' => ['Portable battery', 'Comfortable shoes with grip', 'A small day bag', 'Offline maps downloaded'],
            'days_plan' => [
                [
                    'title' => 'Land, bathe, sleep',
                    'body' => 'Stay in Asakusa or Ueno if you want quieter nights, Shibuya or Shinjuku if you want the city in your window. Day one is a neighborhood walk, a convenience-store dinner if you are wrecked, and an onsen or sento if you can keep your eyes open. Do not book a show for arrival night.',
                ],
                [
                    'title' => 'Old east, then the river',
                    'body' => 'Senso-ji early, before the tour groups thicken. Walk to Kappabashi if kitchen streets interest you. Afternoon in Yanaka or along the Sumida. Evening: one izakaya, not a reservation ladder. Learn the train home while you are still kind to yourself.',
                ],
                [
                    'title' => 'Shibuya without living in the crossing',
                    'body' => 'Do the crossing once, then leave it. Yoyogi Park, Meiji Jingu, and the back streets of Tomigaya or Shimokitazawa will give you better pictures and a better afternoon. Night: a tiny bar or a basement live house. One, not a crawl.',
                ],
                [
                    'title' => 'A day that is not Tokyo-the-brand',
                    'body' => 'Kamakura for the Buddha and the coast, or teamLab if the group wants a spectacle. Either works. The rule is you pick one excursion and come back for dinner in your own neighborhood. That dinner is usually the message people send.',
                ],
                [
                    'title' => 'Last morning, one repeat',
                    'body' => 'Go back to the coffee shop or bowl you liked. Buy the snack you kept talking about. Leave for the airport earlier than your pride wants. Tokyo will still be there. The chat will have enough.',
                ],
            ],
        ],
        'mexico-city-long-weekend' => [
            'slug' => 'mexico-city-long-weekend',
            'title' => 'Mexico City, Roma to the ruins',
            'location' => 'Mexico',
            'days' => 4,
            'season' => 'November–March',
            'miles' => 'Metro + walking',
            'theme' => 'mesa',
            'hook' => 'A long weekend that balances plazas, one serious museum, and a morning at Teotihuacan before the heat.',
            'share' => 'CDMX in four days: Roma at night, Teotihuacan at opening, tacos we still argue about.',
            'lede' => 'Stay in Roma Norte or Condesa. The parks do half the hosting for you. This plan leaves room for a late dinner and still gets you to the pyramids before the tour buses.',
            'pack' => ['Altitude patience on day one', 'Sunscreen', 'A light jacket for night', 'Small bills'],
            'days_plan' => [
                [
                    'title' => 'Parks and a gentle first dinner',
                    'body' => 'Walk Parque México and the Roma streets. Coffee, a bookstore, no museum yet. Dinner close to the hotel. The altitude is not a personality test. Drink water and go to bed.',
                ],
                [
                    'title' => 'Centro, then one museum',
                    'body' => 'Zócalo, the cathedral, and the Palacio de Bellas Artes from the outside at least. Then choose: Anthropology if you want the long hall, or Soumaya / Jumex if you want a shorter, stranger afternoon. Evening back in Roma. Mezcal is optional; a long table is not.',
                ],
                [
                    'title' => 'Teotihuacan at opening',
                    'body' => 'Leave the city early. Climb what you are allowed to climb, walk the Avenue of the Dead, and be gone before the middle of the day. Afternoon is a nap and a neighborhood you have not seen — Coyoacán if you have the legs, or just the same park again.',
                ],
                [
                    'title' => 'Market morning, fly late if you can',
                    'body' => 'Medellín or a smaller market, fruit, and the salsa you will fail to recreate. If your flight is at night, add a last long lunch. Send the photo of the table, not the airport.',
                ],
            ],
        ],
    ];
}

function tftc_trip(string $slug): ?array
{
    $trips = tftc_trips();
    return $trips[$slug] ?? null;
}

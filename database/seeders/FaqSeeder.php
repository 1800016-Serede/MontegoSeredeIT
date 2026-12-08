<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            // =============================================
            // BAGGAGE - BAG INFO
            // =============================================
            [
                'category' => 'baggage',
                'question' => 'What is the baggage allowance for flights?',
                'answer' => "Baggage allowance varies by airline and ticket class. Generally:\n\n<strong>Economy Class:</strong>\n• Carry-on: 1 bag (7-10kg) + 1 personal item\n• Checked bag: 1 bag (23kg) - may incur fees on budget airlines\n\n<strong>Business/First Class:</strong>\n• Carry-on: 2 bags (10-14kg each)\n• Checked bags: 2 bags (32kg each)\n\n<strong>Budget Airlines (e.g., Spirit, Frontier, Ryanair):</strong>\n• Usually only a personal item is included\n• All other bags require additional fees\n\nAlways check your specific airline's policy before traveling.",
                'sort_order' => 1,
            ],
            [
                'category' => 'baggage',
                'question' => 'What are the carry-on baggage size limits?',
                'answer' => "Standard carry-on dimensions (may vary by airline):\n\n<strong>Most Airlines:</strong>\n• Size: 22\" x 14\" x 9\" (56 x 36 x 23 cm) including handles and wheels\n• Weight: 7-10 kg (15-22 lbs)\n\n<strong>Personal Item:</strong>\n• Size: 18\" x 14\" x 8\" (fits under seat)\n• Examples: Purse, laptop bag, small backpack\n\n<strong>Tips:</strong>\n• Measure your bag before arriving at the airport\n• Soft-sided bags may squeeze into overhead bins easier\n• If your carry-on is too large, you may be forced to check it (with fees)",
                'sort_order' => 2,
            ],
            [
                'category' => 'baggage',
                'question' => 'What items are prohibited in carry-on luggage?',
                'answer' => "<strong>Prohibited in Carry-On (but OK in Checked Bags):</strong>\n• Sharp objects (knives, scissors over 4\")\n• Sporting goods (bats, golf clubs, hockey sticks)\n• Tools (screwdrivers, wrenches over 7\")\n• Self-defense items (pepper spray, martial arts weapons)\n\n<strong>Prohibited in ALL Luggage:</strong>\n• Explosives and fireworks\n• Flammable items (gasoline, lighter fluid)\n• Compressed gas cylinders\n• Poisons and toxic substances\n• Lithium batteries over 160Wh (spare batteries must be in carry-on)\n\n<strong>Liquids Rule (3-1-1):</strong>\n• Containers must be 3.4oz (100ml) or less\n• All containers in ONE clear quart-sized bag\n• ONE bag per passenger",
                'sort_order' => 3,
            ],
            [
                'category' => 'baggage',
                'question' => 'Can I bring sports equipment or musical instruments?',
                'answer' => "<strong>Musical Instruments:</strong>\n• Small instruments (violin, guitar): Can be carry-on if fits in overhead bin\n• Large instruments: May require purchasing an extra seat\n• Fragile instruments: Consider a hard case\n\n<strong>Sports Equipment:</strong>\n• Golf clubs: Usually checked (fees may apply)\n• Skis/Snowboards: Checked as oversized baggage\n• Surfboards: Checked as oversized (fees vary by airline)\n• Bicycles: Must be boxed, checked as oversized\n\n<strong>Tips:</strong>\n• Call airline in advance for large/unusual items\n• Consider sports equipment insurance\n• Fees typically range \$25-\$150 per item\n• Some airlines offer free sports equipment for elite members",
                'sort_order' => 4,
            ],
            [
                'category' => 'baggage',
                'question' => 'What if my baggage is lost, delayed, or damaged?',
                'answer' => "<strong>Immediate Steps:</strong>\n1. Report to airline baggage service desk BEFORE leaving airport\n2. Get a Property Irregularity Report (PIR) number\n3. Keep all receipts for essential purchases\n\n<strong>Lost Baggage:</strong>\n• Airlines must search for 21 days (international) or 5-7 days (domestic)\n• Compensation up to ~\$3,800 (international) or varies (domestic)\n• File claim with tracking number and contents list\n\n<strong>Delayed Baggage:</strong>\n• Airlines should cover reasonable essential expenses\n• Keep receipts for toiletries, clothing (reasonable amounts)\n• Most bags are found within 24-48 hours\n\n<strong>Damaged Baggage:</strong>\n• Report immediately at airport\n• Take photos of damage\n• Airlines may repair, replace, or compensate\n\n<strong>Tips:</strong>\n• Keep valuables and essentials in carry-on\n• Take photo of bag contents before travel\n• Consider travel insurance for high-value items",
                'sort_order' => 5,
            ],

            // =============================================
            // SPECIAL PASSENGERS
            // =============================================
            [
                'category' => 'special-passengers',
                'question' => 'What is the policy for unaccompanied minors?',
                'answer' => "<strong>Age Requirements:</strong>\n• 5-7 years: Some airlines don't accept, others require direct flights only\n• 8-11 years: Unaccompanied Minor (UM) service required\n• 12-14 years: UM service optional (varies by airline)\n• 15-17 years: Usually can travel as adult\n\n<strong>Unaccompanied Minor Service Includes:</strong>\n• Dedicated airline staff escort\n• Priority boarding\n• In-flight monitoring\n• Handoff to designated guardian at destination\n\n<strong>Requirements:</strong>\n• Advance booking (usually 48+ hours)\n• Completed UM forms with guardian info\n• ID verification at check-in\n• Guardian must wait until plane departs\n• Recipient must show ID at arrival\n\n<strong>Fees:</strong> Typically \$100-\$150 each way (varies by airline)",
                'sort_order' => 10,
            ],
            [
                'category' => 'special-passengers',
                'question' => 'What do I need to know about traveling with infants?',
                'answer' => "<strong>Age Definitions:</strong>\n• Infant: Under 2 years old\n• Lap infant: Sits on adult's lap (free or reduced fare)\n• Infant with seat: Own seat with FAA-approved car seat\n\n<strong>What's Allowed:</strong>\n• Diaper bag (doesn't count as carry-on)\n• Breast milk, formula, juice over 3.4oz (declare at security)\n• Stroller: Gate-checked free\n• Car seat: Can be checked or used on plane\n• Bassinet: Available on long-haul flights (request in advance)\n\n<strong>Documents Needed:</strong>\n• Birth certificate or passport\n• Booking confirmation with infant listed\n\n<strong>Tips:</strong>\n• Book bulkhead seats for more room\n• Feed during takeoff/landing to help ear pressure\n• Bring extra supplies (delays happen)\n• Consider overnight flights when baby sleeps",
                'sort_order' => 11,
            ],
            [
                'category' => 'special-passengers',
                'question' => 'What are the rules for traveling with children?',
                'answer' => "<strong>Children (2-11 years):</strong>\n• Must have own seat\n• Full fare or child discount (varies by airline)\n• Can use FAA-approved car seat or CARES harness\n\n<strong>Seating:</strong>\n• Children under 15 cannot sit in exit rows\n• Airlines often seat families together (not guaranteed)\n• Book early to ensure adjacent seats\n\n<strong>What to Bring:</strong>\n• Snacks (airport food is expensive)\n• Entertainment (tablets, books, games)\n• Comfort items (favorite toy, blanket)\n• Change of clothes in carry-on\n\n<strong>Tips:</strong>\n• Explain security process beforehand\n• Let them walk/run before boarding\n• Board early for overhead bin space\n• Download movies/shows offline before flight",
                'sort_order' => 12,
            ],
            [
                'category' => 'special-passengers',
                'question' => 'Can I fly while pregnant?',
                'answer' => "<strong>General Guidelines:</strong>\n• <28 weeks: Generally safe to fly without restrictions\n• 28-36 weeks: Check airline policy; may need medical certificate\n• >36 weeks (or 32 for multiples): Most airlines won't allow travel\n\n<strong>Medical Certificate May Be Required:</strong>\n• After 28 weeks on some airlines\n• Must be dated within 7 days of travel\n• Should confirm due date and fitness to fly\n\n<strong>Tips for Comfortable Travel:</strong>\n• Book aisle seat for easy movement\n• Wear compression socks\n• Stay hydrated (bring empty water bottle)\n• Walk around every 30-60 minutes\n• Avoid gas-producing foods before flight\n• Wear seatbelt below belly\n\n<strong>When NOT to Fly:</strong>\n• High-risk pregnancy\n• History of premature labor\n• Severe morning sickness\n• Consult your doctor before booking",
                'sort_order' => 13,
            ],
            [
                'category' => 'special-passengers',
                'question' => 'How do I request wheelchair or special assistance?',
                'answer' => "<strong>Types of Assistance Available:</strong>\n• <strong>WCHR</strong>: Wheelchair for ramp - can walk short distances\n• <strong>WCHS</strong>: Wheelchair for steps - can walk to/from seat\n• <strong>WCHC</strong>: Wheelchair for cabin - cannot walk at all\n• Hearing/Visual assistance\n• Oxygen equipment\n\n<strong>How to Request:</strong>\n1. Request when booking (preferred)\n2. Call airline at least 48 hours before\n3. Arrive early (2+ hours domestic, 3+ international)\n4. Confirm at check-in\n\n<strong>What's Provided Free:</strong>\n• Wheelchair and attendant service\n• Priority boarding\n• Assistance through security and boarding\n• Help with carry-on luggage\n\n<strong>Your Own Mobility Device:</strong>\n• Manual wheelchairs: Free in cargo\n• Electric wheelchairs: Free, but notify airline\n• Batteries: Specific rules for lithium batteries",
                'sort_order' => 14,
            ],
            [
                'category' => 'special-passengers',
                'question' => 'What accessibility accommodations are available?',
                'answer' => "<strong>Visual Impairment:</strong>\n• Verbal assistance with navigation\n• Braille safety cards on some airlines\n• Priority boarding for orientation\n• Guide dogs travel free\n\n<strong>Hearing Impairment:</strong>\n• Written communication available\n• Visual alerts for boarding\n• Closed captioning on IFE\n• Hearing dogs travel free\n\n<strong>Mobility Assistance:</strong>\n• Aisle chairs for boarding\n• Accessible lavatories (wide-body aircraft)\n• Movable armrests\n• Priority seating near lavatory\n\n<strong>Cognitive/Developmental Disabilities:</strong>\n• Pre-board for familiarization\n• Request quiet seating area\n• Airlines trained in assisting\n• Consider flying during off-peak times\n\n<strong>How to Request:</strong>\n• Note special needs when booking\n• Call airline 48+ hours before\n• Arrive early to allow extra time",
                'sort_order' => 15,
            ],

            // =============================================
            // PETS
            // =============================================
            [
                'category' => 'pets',
                'question' => 'Can I bring my pet on the flight?',
                'answer' => "<strong>In-Cabin Pets:</strong>\n• Usually cats and small dogs only\n• Must fit in carrier under seat\n• Carrier max: 18\" x 11\" x 11\"\n• Pet + carrier usually under 20 lbs\n• Fee: \$95-\$200 each way\n\n<strong>Checked Pets (Cargo):</strong>\n• Larger pets in climate-controlled cargo\n• IATA-approved hard-sided kennel required\n• Fee: \$200-\$500+ depending on size/route\n• Temperature restrictions may apply\n\n<strong>Service Animals:</strong>\n• Dogs trained for specific tasks\n• Documentation required (DOT form)\n• No fee charged\n• Emotional support animals: policies vary\n\n<strong>Not Allowed:</strong>\n• Snub-nosed breeds (pugs, bulldogs) in cargo - breathing risk\n• Some exotic animals\n• Aggressive breeds (varies by airline)",
                'sort_order' => 20,
            ],
            [
                'category' => 'pets',
                'question' => 'What are the pet carrier requirements?',
                'answer' => "<strong>In-Cabin Carrier Requirements:</strong>\n• Soft or hard-sided\n• Max dimensions: 18\" x 11\" x 11\" (varies by airline)\n• Leak-proof bottom\n• Ventilation on at least 2 sides\n• Pet must be able to stand, turn, lie down\n• Must fit completely under seat\n\n<strong>Cargo Kennel Requirements:</strong>\n• IATA-approved hard-sided kennel\n• Size: Pet must stand and turn comfortably\n• Ventilation on all sides\n• Live animal stickers\n• Water dish attached inside\n• No wheels (or wheels removed)\n\n<strong>Preparation Tips:</strong>\n• Get pet used to carrier weeks before\n• Include familiar blanket/toy\n• Don't feed 4-6 hours before flight\n• Freeze water dish so it doesn't spill",
                'sort_order' => 21,
            ],
            [
                'category' => 'pets',
                'question' => 'What pet documentation do I need for travel?',
                'answer' => "<strong>Domestic Travel (Within Country):</strong>\n• Health certificate (within 10 days of travel)\n• Proof of rabies vaccination\n• Some states have additional requirements\n\n<strong>International Travel:</strong>\n• Health certificate (USDA endorsed for US travelers)\n• Rabies vaccination certificate\n• Microchip (ISO 15-digit)\n• Import permit (some countries)\n• Parasite treatment (some countries)\n\n<strong>Specific Country Requirements:</strong>\n• EU: EU pet passport or third-country certificate\n• UK: Animal Health Certificate, tapeworm treatment\n• Australia/NZ: Lengthy quarantine process\n• Hawaii: 120-day pre-travel program or 5-day quarantine\n\n<strong>Service Animals:</strong>\n• DOT Service Animal Transportation Form\n• Proof of training\n• Veterinary health form",
                'sort_order' => 22,
            ],

            // =============================================
            // CHECK-IN & AIRPORT
            // =============================================
            [
                'category' => 'check-in',
                'question' => 'How do I check in online for my flight?',
                'answer' => "<strong>When to Check In:</strong>\n• Online check-in opens: 24-48 hours before departure\n• Best time: As soon as it opens for best seat selection\n• Closes: 1-2 hours before departure\n\n<strong>How to Check In:</strong>\n1. Go to airline website or app\n2. Enter booking reference and last name\n3. Confirm passenger details\n4. Select seats (if not already done)\n5. Add any extras (bags, meals)\n6. Download or print boarding pass\n\n<strong>Benefits of Online Check-In:</strong>\n• Skip check-in counter lines\n• Early seat selection\n• Digital boarding pass on phone\n• Faster airport experience\n\n<strong>When You MUST Check In at Airport:</strong>\n• Traveling with pets\n• Unaccompanied minors\n• Oversized baggage\n• Document verification needed\n• International flights (some airlines)",
                'sort_order' => 30,
            ],
            [
                'category' => 'check-in',
                'question' => 'How early should I arrive at the airport?',
                'answer' => "<strong>Recommended Arrival Times:</strong>\n\n<strong>Domestic Flights:</strong>\n• Standard: 2 hours before departure\n• Peak times/holidays: 2.5-3 hours\n• With checked bags: Add 30 minutes\n\n<strong>International Flights:</strong>\n• Standard: 3 hours before departure\n• First-time international: 3.5 hours\n• Complex connections: 4 hours\n\n<strong>Factors That May Require More Time:</strong>\n• Traveling with children/pets\n• Special assistance needed\n• Large/oversized baggage\n• Peak travel days (Friday, Sunday)\n• Holiday periods\n• Visa/immigration document checks\n\n<strong>Cutting It Close?</strong>\n• Check-in counters close: 45-60 min before departure\n• Boarding gates close: 15-30 min before departure\n• TSA recommends 30 min minimum at security",
                'sort_order' => 31,
            ],
            [
                'category' => 'check-in',
                'question' => 'What is TSA PreCheck and how do I get it?',
                'answer' => "<strong>What is TSA PreCheck?</strong>\n• Expedited security screening program\n• Keep shoes, belt, light jacket on\n• Laptop and liquids stay in bag\n• Shorter dedicated lines\n\n<strong>How to Apply:</strong>\n1. Apply online at tsa.gov/precheck\n2. Schedule in-person appointment\n3. Bring ID and documents\n4. Pay \$78 fee (5-year membership)\n5. Receive Known Traveler Number (KTN)\n\n<strong>Processing Time:</strong>\n• Background check: 2-3 weeks typically\n• Some get approval in days\n\n<strong>Eligible Programs:</strong>\n• TSA PreCheck: Domestic + some international\n• Global Entry: Includes TSA PreCheck + faster customs (\$100, 5 years)\n• CLEAR: Biometric ID verification (separate program)\n\n<strong>Tips:</strong>\n• Add KTN to airline profile for automatic inclusion\n• Not guaranteed on every flight\n• Credit cards often reimburse application fee",
                'sort_order' => 32,
            ],
            [
                'category' => 'check-in',
                'question' => 'How do I get my boarding pass?',
                'answer' => "<strong>Ways to Get Your Boarding Pass:</strong>\n\n<strong>1. Mobile Boarding Pass:</strong>\n• Check in via airline app\n• Save to Apple Wallet or Google Pay\n• Screenshot as backup\n• Most convenient option\n\n<strong>2. Print at Home:</strong>\n• Check in online\n• Print boarding pass PDF\n• Good backup for international travel\n\n<strong>3. Airport Kiosk:</strong>\n• Use self-service kiosk\n• Enter confirmation code or scan passport\n• Print boarding pass\n\n<strong>4. Check-in Counter:</strong>\n• Agent prints boarding pass\n• Required for some situations (pets, special assistance)\n\n<strong>What's on Your Boarding Pass:</strong>\n• Name, flight number, date\n• Departure/arrival cities and times\n• Gate and seat number\n• Boarding group/zone\n• TSA PreCheck indicator (if applicable)\n• Barcode for scanning",
                'sort_order' => 33,
            ],
            [
                'category' => 'check-in',
                'question' => 'What should I know about airport security?',
                'answer' => "<strong>Before Security:</strong>\n• Have boarding pass and ID ready\n• Remove items from pockets\n• Wear easy-to-remove shoes\n\n<strong>At Security Checkpoint:</strong>\n• Place items in bins: laptop, liquids bag, shoes, belt, jacket\n• Walk through metal detector or body scanner\n• Collect belongings and repack\n\n<strong>Liquids Rule (3-1-1):</strong>\n• 3.4 oz (100ml) containers max\n• 1 quart-sized clear bag\n• 1 bag per passenger\n• Exceptions: Medication, baby formula (declare to agent)\n\n<strong>TSA PreCheck Benefits:</strong>\n• Keep shoes, belt, light jacket on\n• Laptop stays in bag\n• Liquids stay in bag\n• Faster lines\n\n<strong>Prohibited Items:</strong>\n• Weapons, sharp objects\n• Large tools\n• Sporting equipment (check instead)\n• Full-size toiletries\n\n<strong>Tips:</strong>\n• Arrive early during peak times\n• Organize bag for easy screening\n• Don't joke about security threats",
                'sort_order' => 34,
            ],

            // =============================================
            // FLIGHTS - CHANGES & CANCELLATIONS
            // =============================================
            [
                'category' => 'flights',
                'question' => 'How do I change my flight booking?',
                'answer' => "<strong>Ways to Change Your Flight:</strong>\n1. Online: Manage Booking on airline website\n2. Airline App\n3. Call airline customer service\n4. At airport counter (if urgent)\n\n<strong>What Can Be Changed:</strong>\n• Date and time\n• Route (may have fare difference)\n• Passenger name (policies vary, often restricted)\n• Add services (bags, seats, meals)\n\n<strong>Fees & Policies:</strong>\n• Basic Economy: Usually no changes allowed\n• Standard Economy: \$0-\$200 change fee + fare difference\n• Business/First: Often free changes\n• Same-day changes: Sometimes free or reduced fee\n\n<strong>Tips:</strong>\n• Change within 24 hours of booking: Usually free\n• Book flexible fares for important trips\n• Check if travel insurance covers changes\n• Sign up for price drop alerts",
                'sort_order' => 40,
            ],
            [
                'category' => 'flights',
                'question' => 'What is the flight cancellation policy?',
                'answer' => "<strong>24-Hour Rule (US DOT):</strong>\n• Cancel within 24 hours of booking = Full refund\n• Flight must be 7+ days away\n• Applies to all airlines selling in US\n\n<strong>Cancellation by Fare Type:</strong>\n• <strong>Basic Economy</strong>: No refund, may get credit minus fees\n• <strong>Regular Economy</strong>: Credit or refund minus change fee\n• <strong>Refundable fares</strong>: Full refund to original payment\n• <strong>Award tickets</strong>: Miles returned, fees vary\n\n<strong>Airline-Initiated Cancellation:</strong>\n• Full refund guaranteed\n• Rebooking on next available flight\n• Possible compensation (varies by region)\n\n<strong>How to Cancel:</strong>\n1. Manage Booking online\n2. Call airline directly\n3. Request refund vs. credit (important!)\n\n<strong>Travel Insurance:</strong>\n• Cancel for Any Reason (CFAR) coverage\n• Medical cancellation coverage\n• Trip interruption coverage",
                'sort_order' => 41,
            ],
            [
                'category' => 'flights',
                'question' => 'How do I get a refund for my flight?',
                'answer' => "<strong>When You're Entitled to a Refund:</strong>\n• Airline cancels your flight\n• Significant schedule change (2+ hours)\n• Downgrade from purchased cabin class\n• Refundable ticket cancelled by you\n• Within 24 hours of booking\n\n<strong>How to Request:</strong>\n1. Go to airline's Manage Booking\n2. Look for \"Request Refund\" option\n3. Or call airline customer service\n4. Keep confirmation number handy\n\n<strong>Refund Timeline:</strong>\n• Credit card: 7 business days (US law)\n• Cash/check: 20 business days\n• Travel credit: Often immediate\n\n<strong>Credit vs. Refund:</strong>\n• Always request REFUND first\n• Credits may expire (usually 1 year)\n• Credits may have booking restrictions\n\n<strong>Dispute:</strong>\n• File DOT complaint if airline refuses valid refund\n• Credit card chargeback (last resort)",
                'sort_order' => 42,
            ],
            [
                'category' => 'flights',
                'question' => 'What should I do if my flight is delayed or cancelled?',
                'answer' => "<strong>Immediate Steps:</strong>\n1. Check airline app for rebooking options\n2. Join customer service line AND call simultaneously\n3. Check alternative airlines/routes\n4. Keep all receipts for expenses\n\n<strong>Your Rights (US):</strong>\n• Full refund if you choose not to travel\n• Rebooking on next available flight\n• No legal requirement for meals/hotels (domestic)\n\n<strong>Your Rights (EU - EC 261):</strong>\n• €250-€600 compensation for delays 3+ hours\n• Meals and refreshments\n• Hotel if overnight delay\n• Transport to hotel\n• 2 phone calls/emails\n\n<strong>What Airlines Typically Offer:</strong>\n• Rebooking on partner airlines\n• Meal vouchers (4+ hour delays)\n• Hotel vouchers (overnight delays, airline fault)\n• Travel credits/miles as goodwill\n\n<strong>Tips:</strong>\n• Have backup flight options researched\n• Know the rebooking policies\n• Be polite but firm with agents\n• Document everything",
                'sort_order' => 43,
            ],
            [
                'category' => 'flights',
                'question' => 'How do I select or change my seat?',
                'answer' => "<strong>When You Can Select Seats:</strong>\n• During booking (may cost extra)\n• At online check-in (24-48 hours before)\n• At airport check-in counter\n• At the gate (limited options)\n\n<strong>Seat Types & Fees:</strong>\n• <strong>Standard seats</strong>: Often free at check-in\n• <strong>Extra legroom</strong>: \$15-\$75\n• <strong>Exit row</strong>: \$25-\$100 (must be able-bodied adult)\n• <strong>Preferred/front seats</strong>: \$10-\$50\n• <strong>Window/Aisle guarantee</strong>: Sometimes extra fee\n\n<strong>Tips for Better Seats:</strong>\n• Check in exactly when it opens\n• Set fare alerts - prices may drop\n• Elite status = free seat selection\n• SeatGuru.com shows best seats on each plane\n• Call airline for special requests\n\n<strong>Can't Sit Together?</strong>\n• Ask gate agent politely\n• Other passengers often willing to swap",
                'sort_order' => 44,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL
            // =============================================
            [
                'category' => 'international',
                'question' => 'What passport requirements should I know?',
                'answer' => "<strong>General Requirements:</strong>\n• Valid passport required for all international travel\n• Most countries require 6 months validity beyond travel dates\n• At least 2 blank pages for stamps\n\n<strong>Passport Validity Rules by Destination:</strong>\n• EU/Schengen: 3 months beyond departure\n• Most of Asia: 6 months beyond arrival\n• Most of Americas: 6 months recommended\n• Middle East: 6 months typically required\n\n<strong>Getting/Renewing a Passport:</strong>\n• New passport: 8-11 weeks processing\n• Renewal: 8-11 weeks processing\n• Expedited: 5-7 weeks (extra \$60)\n• Emergency: Same-day at passport agency (appointment required)\n\n<strong>Tips:</strong>\n• Renew 9+ months before expiration\n• Make copies of passport (store separately)\n• Register with embassy when traveling abroad\n• Consider passport card for land/sea Canada/Mexico travel",
                'sort_order' => 50,
            ],
            [
                'category' => 'international',
                'question' => 'Do I need a visa for my destination?',
                'answer' => "<strong>Visa Types:</strong>\n• <strong>Visa-free</strong>: No visa needed (e.g., US citizens to EU for 90 days)\n• <strong>Visa on arrival</strong>: Get visa at destination airport\n• <strong>eVisa/ETA</strong>: Apply online before travel\n• <strong>Traditional visa</strong>: Apply at embassy/consulate\n\n<strong>How to Check Requirements:</strong>\n1. Visit destination country's embassy website\n2. Check your country's foreign affairs website\n3. Use visa checking tools (iVisa, VisaHQ)\n\n<strong>Common eVisa/ETA Examples:</strong>\n• US: ESTA for Visa Waiver Program countries\n• Canada: eTA for visa-exempt countries\n• Australia: ETA or eVisitor\n• UK: Electronic Travel Authorisation (ETA)\n• EU: ETIAS (coming soon)\n\n<strong>Tips:</strong>\n• Apply well in advance (some take weeks)\n• Have return ticket and hotel booking ready\n• Proof of funds may be required\n• Check if transit visa needed for layovers",
                'sort_order' => 51,
            ],
            [
                'category' => 'international',
                'question' => 'What are the customs and immigration procedures?',
                'answer' => "<strong>Immigration (Passport Control):</strong>\n• Have passport and arrival card ready\n• Answer questions about trip purpose, duration\n• May need to show return ticket, hotel booking\n• Biometrics (photo, fingerprints) often required\n\n<strong>Customs Declaration:</strong>\n• Declare items over duty-free limits\n• Declare cash over \$10,000 (or equivalent)\n• Declare food, plants, animals (many countries)\n• Declare medications (especially controlled substances)\n\n<strong>Duty-Free Limits (Example - US):</strong>\n• \$800 worth of goods\n• 1 liter of alcohol (21+)\n• 200 cigarettes or 100 cigars\n\n<strong>Prohibited/Restricted Items:</strong>\n• Fresh fruits, vegetables, meats (varies by country)\n• Plants and seeds\n• Cultural artifacts\n• Counterfeit goods\n\n<strong>Global Entry (US):</strong>\n• Pre-approved travelers skip regular lines\n• Use kiosks for quick processing\n• \$100 for 5 years",
                'sort_order' => 52,
            ],
            [
                'category' => 'international',
                'question' => 'What digital immigration forms do I need to complete?',
                'answer' => "<strong>Common Digital Forms:</strong>\n\n<strong>United States:</strong>\n• ESTA (Visa Waiver countries) - Apply 72+ hours before\n• Customs Declaration (paper or Mobile Passport app)\n\n<strong>Canada:</strong>\n• eTA (visa-exempt visitors) - Apply before booking flight\n• ArriveCAN (may be required)\n\n<strong>United Kingdom:</strong>\n• ETA (Electronic Travel Authorisation) - Apply in advance\n\n<strong>European Union:</strong>\n• ETIAS (coming soon for visa-exempt travelers)\n\n<strong>Australia:</strong>\n• ETA or eVisitor - Apply via app or online\n• Digital Passenger Declaration\n\n<strong>Tips:</strong>\n• Complete forms BEFORE arriving at airport\n• Save confirmation on phone and print copy\n• Keep approval email accessible offline\n• Some require payment (\$10-\$20 typically)",
                'sort_order' => 53,
            ],

            // =============================================
            // HOTELS
            // =============================================
            [
                'category' => 'hotels',
                'question' => 'What are standard hotel check-in and check-out times?',
                'answer' => "<strong>Standard Times:</strong>\n• Check-in: 3:00 PM (15:00)\n• Check-out: 11:00 AM (11:00)\n\n<strong>Early Check-in:</strong>\n• Request in advance or at arrival\n• May be available if room is ready\n• Early check-in fee: \$20-\$50 typically\n• Elite members often get free early check-in\n\n<strong>Late Check-out:</strong>\n• Request at front desk morning of departure\n• May be complimentary if hotel isn't full\n• Late check-out fee: \$20-\$100\n• 1-2 hours extension often free\n\n<strong>Tips:</strong>\n• Book directly with hotel for flexibility\n• Mention special occasions\n• Join loyalty program before stay\n• If arriving early, ask to store luggage\n• If leaving late, use the pool/gym first",
                'sort_order' => 60,
            ],
            [
                'category' => 'hotels',
                'question' => 'What is the hotel cancellation policy?',
                'answer' => "<strong>Typical Cancellation Policies:</strong>\n\n<strong>Flexible Rate:</strong>\n• Free cancellation until 24-48 hours before\n• Full refund to original payment method\n• Higher nightly rate\n\n<strong>Non-Refundable Rate:</strong>\n• Lower price (10-20% discount)\n• No refund if cancelled\n• May allow date changes (fees apply)\n\n<strong>Advance Purchase:</strong>\n• Paid at booking\n• Usually non-refundable\n• Best for certain travel plans\n\n<strong>How to Cancel:</strong>\n1. Log into booking account\n2. Find reservation and select \"Cancel\"\n3. Or call hotel directly\n4. Get cancellation confirmation number\n\n<strong>Tips:</strong>\n• Book flexible if plans might change\n• Check policy BEFORE booking\n• Set calendar reminder for cancellation deadline\n• Travel insurance can cover non-refundable bookings",
                'sort_order' => 61,
            ],
            [
                'category' => 'hotels',
                'question' => 'When do I pay for my hotel?',
                'answer' => "<strong>Payment Options:</strong>\n\n<strong>Pay at Hotel:</strong>\n• Credit card hold at booking (authorization)\n• Full payment at check-out\n• Can change payment method at hotel\n\n<strong>Pay Now (Prepaid):</strong>\n• Charged when booking\n• Often lower rates\n• Usually non-refundable\n\n<strong>At Check-in:</strong>\n• Credit/debit card required for incidentals\n• Hold: \$50-\$200 per night typically\n• Debit cards: Actual hold on funds\n• Released 3-7 days after check-out\n\n<strong>Resort Fees:</strong>\n• Mandatory daily fee at some hotels\n• Covers WiFi, pool, gym, etc.\n• \$25-\$50 per night\n• Paid at check-out (not in advertised rate)\n\n<strong>Taxes:</strong>\n• City/state hotel taxes: 10-18%\n• Tourism taxes in some cities\n• Added to final bill",
                'sort_order' => 62,
            ],
            [
                'category' => 'hotels',
                'question' => 'What hotel amenities are typically included?',
                'answer' => "<strong>Usually Included:</strong>\n• WiFi (basic speed)\n• Towels and linens\n• Basic toiletries (shampoo, soap)\n• In-room safe\n• Coffee maker or tea kettle\n• Housekeeping\n\n<strong>May Have Extra Fee:</strong>\n• Premium/fast WiFi\n• Parking (especially in cities)\n• Breakfast\n• Mini bar items\n• Room service\n• Spa/gym access (at some hotels)\n\n<strong>Common Amenities by Hotel Type:</strong>\n• <strong>Budget</strong>: Basic WiFi, TV, AC\n• <strong>Mid-range</strong>: + Pool, fitness center, breakfast\n• <strong>Luxury</strong>: + Spa, concierge, premium toiletries, robes\n• <strong>Resort</strong>: + Multiple pools, activities, kids club\n\n<strong>Tips:</strong>\n• Check what's included before booking\n• Ask about waived fees for loyalty members\n• Resort fees bundle amenities at a \"discount\"",
                'sort_order' => 63,
            ],

            // =============================================
            // CAR RENTALS
            // =============================================
            [
                'category' => 'cars',
                'question' => 'What do I need to rent a car?',
                'answer' => "<strong>Required Documents:</strong>\n• Valid driver's license (in Latin alphabet or with IDP)\n• Credit card in driver's name\n• Booking confirmation\n• Passport (for international rentals)\n\n<strong>Age Requirements:</strong>\n• Minimum age: 21-25 (varies by company/location)\n• Under 25: Young driver surcharge (\$20-\$30/day)\n• Senior drivers: Some destinations have max age limits\n\n<strong>International Driving Permit (IDP):</strong>\n• Required in many countries\n• Translates your license\n• Get from AAA or automobile club before travel\n• Must carry with original license\n\n<strong>Credit Card Requirements:</strong>\n• Major credit card (Visa, Mastercard, Amex)\n• In renter's name\n• With sufficient credit limit for hold\n• Debit cards: Often not accepted or require extra steps",
                'sort_order' => 70,
            ],
            [
                'category' => 'cars',
                'question' => 'What car rental insurance do I need?',
                'answer' => "<strong>Types of Coverage:</strong>\n\n<strong>CDW/LDW (Collision/Loss Damage Waiver):</strong>\n• Covers damage to rental car\n• Usually has deductible (\$0-\$1,000)\n• \$15-\$30/day if purchased at counter\n\n<strong>Liability Insurance:</strong>\n• Covers damage you cause to others\n• Often included in base rate\n• May want supplemental for higher limits\n\n<strong>Personal Effects Coverage:</strong>\n• Covers theft of belongings from car\n• Usually covered by homeowner's/renter's insurance\n\n<strong>Alternative Coverage Sources:</strong>\n• Your auto insurance policy (check before travel)\n• Credit card benefits (Visa, Mastercard, Amex)\n• Travel insurance policies\n\n<strong>Tips:</strong>\n• Check existing coverage BEFORE booking\n• Premium credit cards often include primary CDW\n• Take photos of car at pickup\n• Decline coverage you already have",
                'sort_order' => 71,
            ],
            [
                'category' => 'cars',
                'question' => 'What is the car rental fuel policy?',
                'answer' => "<strong>Common Fuel Policies:</strong>\n\n<strong>Full-to-Full:</strong>\n• Pick up with full tank\n• Return with full tank\n• Most economical option\n• Fill up near airport before return\n\n<strong>Full-to-Empty (Prepaid):</strong>\n• Pay for full tank upfront\n• Return empty (no refund for unused fuel)\n• Only good if you'll use all fuel\n\n<strong>Same-to-Same:</strong>\n• Return with same level as pickup\n• Less common\n\n<strong>Fees for Not Following Policy:</strong>\n• Rental companies charge premium rates (\$5-\$10/gallon)\n• Refueling service fee (\$10-\$20) may apply\n\n<strong>Tips:</strong>\n• Take photo of fuel gauge at pickup\n• Note fuel level on rental agreement\n• Find gas stations near return location\n• Apps like GasBuddy find cheap fuel",
                'sort_order' => 72,
            ],
            [
                'category' => 'cars',
                'question' => 'What extra fees should I watch for with car rentals?',
                'answer' => "<strong>Common Additional Fees:</strong>\n\n<strong>Airport Surcharge:</strong>\n• 10-15% extra for airport pickup\n• Consider off-airport location to save\n\n<strong>Young Driver Fee:</strong>\n• Under 25: \$20-\$35/day extra\n\n<strong>Additional Driver:</strong>\n• \$10-\$15/day per driver\n• Often free for spouse/domestic partner\n\n<strong>One-Way Rental:</strong>\n• Dropping at different location: \$50-\$500+\n\n<strong>Equipment:</strong>\n• GPS: \$10-\$15/day (use phone instead)\n• Child seat: \$10-\$15/day (bring your own)\n• Toll transponder: \$5-\$10/day + tolls\n\n<strong>After-Hours Return:</strong>\n• Some locations charge extra\n• Or may be closed\n\n<strong>Tips:</strong>\n• Compare total price, not daily rate\n• Book through rental company directly for best cancellation\n• Use discount codes (AAA, airlines, employers)\n• Check for all-inclusive rates",
                'sort_order' => 73,
            ],

            // =============================================
            // TRAINS
            // =============================================
            [
                'category' => 'trains',
                'question' => 'How do I book train tickets?',
                'answer' => "<strong>Booking Options:</strong>\n\n<strong>Direct from Rail Operator:</strong>\n• Amtrak (USA), Eurostar, SNCF, Deutsche Bahn, etc.\n• Best for loyalty points\n• Most flexible changes/cancellations\n\n<strong>Third-Party Sites:</strong>\n• Trainline, Rail Europe, Omio\n• Compare multiple operators\n• Sometimes better deals\n\n<strong>At the Station:</strong>\n• Ticket windows or machines\n• May pay full price (no advance discounts)\n• Good for last-minute travel\n\n<strong>Ticket Types:</strong>\n• <strong>Advance/Saver</strong>: Cheapest, specific train only\n• <strong>Flexible</strong>: Any train, higher price\n• <strong>First Class</strong>: More space, meals, lounge access\n• <strong>Rail Pass</strong>: Unlimited travel in period/region\n\n<strong>Tips:</strong>\n• Book 6-12 weeks ahead for best prices\n• Check for rail passes for multiple trips\n• Download tickets to phone\n• Print backup for international travel",
                'sort_order' => 80,
            ],
            [
                'category' => 'trains',
                'question' => 'What are rail passes and are they worth it?',
                'answer' => "<strong>Popular Rail Passes:</strong>\n\n<strong>Eurail Pass (Europe):</strong>\n• Available for non-European residents\n• Covers 33+ countries\n• Options: Global, regional, single country\n• Flexible (travel days) or continuous\n\n<strong>Japan Rail Pass:</strong>\n• Covers JR trains including Shinkansen\n• 7, 14, or 21 days\n• Must buy before arriving in Japan\n• Best for long-distance travel\n\n<strong>USA Rail Pass (Amtrak):</strong>\n• 10 segments in 30 days\n• Good for cross-country trips\n\n<strong>Is It Worth It?</strong>\n• Calculate individual ticket costs first\n• Usually worth it for 3+ long-distance trips\n• Provides flexibility to change plans\n• Not always cheapest option\n\n<strong>Tips:</strong>\n• Activate only when starting travel\n• Some trains require reservations (extra fee)\n• Buy before traveling (better prices)\n• Consider point-to-point for short trips",
                'sort_order' => 81,
            ],
            [
                'category' => 'trains',
                'question' => 'What should I know about train stations and boarding?',
                'answer' => "<strong>Arriving at the Station:</strong>\n• Arrive 30 minutes early (longer for high-speed trains)\n• Check departure boards for platform/track number\n• Platforms often announced 15-20 min before\n\n<strong>Boarding:</strong>\n• No security screening like airports (usually)\n• Find your car number on ticket\n• Reserved seats have seat numbers on ticket\n• Unreserved: Sit in any available seat in your class\n\n<strong>What to Bring:</strong>\n• Ticket (digital or printed)\n• ID/passport (international trains)\n• Reservation confirmation (if required)\n\n<strong>Station Amenities:</strong>\n• Luggage storage/lockers\n• Waiting lounges (first class)\n• Shops and restaurants\n• WiFi (often available)\n\n<strong>Tips:</strong>\n• Large stations can be confusing - allow time\n• Some stations have multiple terminals\n• Check which station in multi-station cities\n• Keep luggage with you or locked",
                'sort_order' => 82,
            ],

            // =============================================
            // CRUISES
            // =============================================
            [
                'category' => 'cruises',
                'question' => 'What documents do I need for a cruise?',
                'answer' => "<strong>Identification:</strong>\n\n<strong>Closed-Loop Cruises (US):</strong>\n• Start and end at same US port\n• US citizens: Government-issued photo ID + birth certificate\n• Passport recommended but not required\n\n<strong>International Cruises:</strong>\n• Valid passport (6 months validity recommended)\n• Visas if required for ports of call\n\n<strong>Other Documents:</strong>\n• Cruise booking confirmation\n• Boarding pass (complete online check-in)\n• Credit card for onboard account\n• Vaccination records (COVID, yellow fever for some)\n• Travel insurance documents\n\n<strong>Tips:</strong>\n• Complete online check-in before arrival\n• Upload documents to cruise line app\n• Bring copies of all documents\n• Check visa requirements for every port\n• Passport gives flexibility if plans change",
                'sort_order' => 90,
            ],
            [
                'category' => 'cruises',
                'question' => 'What is included in cruise fare?',
                'answer' => "<strong>Typically Included:</strong>\n• Accommodation in your cabin\n• Most meals (main dining room, buffet, some specialty)\n• Entertainment (shows, movies, activities)\n• Pool, gym, fitness classes\n• Kids' clubs\n• Room service (may have delivery fee)\n\n<strong>NOT Included:</strong>\n• Gratuities/tips (\$15-\$20/person/day)\n• Alcoholic beverages\n• Specialty restaurants (\$25-\$75/person)\n• Shore excursions\n• Spa treatments\n• Casino gambling\n• WiFi packages\n• Photos\n\n<strong>Optional Packages:</strong>\n• Drink package: \$50-\$100/day\n• Specialty dining package\n• WiFi package: \$10-\$20/day\n• Shore excursion credits\n\n<strong>Tips:</strong>\n• Compare all-inclusive lines vs. traditional\n• Book packages before cruise for discounts\n• Set daily budget for extras\n• Prepay gratuities to spread cost",
                'sort_order' => 91,
            ],
            [
                'category' => 'cruises',
                'question' => 'What should I pack for a cruise?',
                'answer' => "<strong>Clothing:</strong>\n• Casual daywear (shorts, sundresses, swimsuits)\n• Elegant/formal attire for formal nights\n• Smart casual for main dining\n• Layers (ships are air-conditioned)\n• Comfortable walking shoes for ports\n• Sandals/flip-flops for pool area\n\n<strong>Essentials:</strong>\n• Passport and cruise documents\n• Medications (in original containers)\n• Sunscreen and sunglasses\n• Power strip (no surge protector)\n• Lanyard for ship card\n• Small day bag for excursions\n\n<strong>Nice to Have:</strong>\n• Magnetic hooks (cabin walls are metal)\n• Over-door shoe organizer\n• Night light\n• Refillable water bottle\n• Motion sickness remedies\n• Binoculars\n\n<strong>Not Allowed:</strong>\n• Alcohol (usually confiscated)\n• Irons/steamers\n• Hot plates/candles\n• Surge protectors\n• Drones\n\n<strong>Tip:</strong> Pack essentials in carry-on - luggage may arrive later.",
                'sort_order' => 92,
            ],

            // =============================================
            // TOURS & ACTIVITIES
            // =============================================
            [
                'category' => 'tours',
                'question' => 'How do I book tours and activities?',
                'answer' => "<strong>Booking Options:</strong>\n\n<strong>Through MilesTour:</strong>\n• Browse tours in destination section\n• Filter by date, price, type\n• Instant confirmation for most\n\n<strong>Third-Party Platforms:</strong>\n• Viator, GetYourGuide, Klook\n• Compare prices and reviews\n\n<strong>Direct with Operator:</strong>\n• Local tour companies\n• Hotel concierge\n• Sometimes cheaper, less protection\n\n<strong>On-Site:</strong>\n• Tourist information offices\n• Street vendors (use caution)\n• Hotel tour desks\n\n<strong>What to Consider:</strong>\n• Group size (small groups usually better)\n• Language offered\n• What's included (transport, meals, entrance fees)\n• Meeting point and time\n• Physical difficulty level\n• Cancellation policy\n\n<strong>Tips:</strong>\n• Read recent reviews\n• Book popular tours in advance\n• Print or download voucher\n• Confirm 24 hours before",
                'sort_order' => 100,
            ],
            [
                'category' => 'tours',
                'question' => 'What is the tour cancellation policy?',
                'answer' => "<strong>Common Policies:</strong>\n\n<strong>Free Cancellation:</strong>\n• Cancel 24-48 hours before: Full refund\n• Cancel within 24 hours: Usually no refund\n• No-show: No refund\n\n<strong>Moderate Policy:</strong>\n• Cancel 7+ days: Full refund\n• Cancel 3-7 days: 50% refund\n• Cancel <3 days: No refund\n\n<strong>Strict Policy:</strong>\n• Cancel 14+ days: Full refund\n• Cancel <14 days: No refund\n• Common for exclusive/small group tours\n\n<strong>How to Cancel:</strong>\n1. Log into booking account\n2. Find tour reservation\n3. Select \"Cancel\" or \"Request Refund\"\n4. Get confirmation email\n\n<strong>Tips:</strong>\n• Check policy BEFORE booking\n• Book tours with free cancellation when possible\n• Consider travel insurance for non-refundable tours\n• Weather cancellations usually get full refund",
                'sort_order' => 101,
            ],
            [
                'category' => 'tours',
                'question' => 'How do I use my tour voucher?',
                'answer' => "<strong>Types of Vouchers:</strong>\n\n<strong>Digital/Mobile Voucher:</strong>\n• Saved in email or app\n• Show on phone screen\n• QR code scanned by operator\n\n<strong>Printed Voucher:</strong>\n• Print from email or account\n• Required by some operators\n• Good backup option\n\n<strong>Redemption Process:</strong>\n1. Arrive at meeting point on time\n2. Present voucher to tour guide/operator\n3. Confirm booking details (name, date, participants)\n4. Receive tickets/wristband if applicable\n\n<strong>What's on Your Voucher:</strong>\n• Confirmation number\n• Tour name and date\n• Meeting point and time\n• Number of participants\n• What's included\n• Operator contact info\n\n<strong>Tips:</strong>\n• Screenshot voucher (no signal needed)\n• Arrive 15 minutes early\n• Have operator's phone number handy\n• Know meeting point address exactly",
                'sort_order' => 102,
            ],

            // =============================================
            // BOOKINGS & PAYMENTS
            // =============================================
            [
                'category' => 'bookings',
                'question' => 'How do I find or view my booking?',
                'answer' => "<strong>Where to Find Your Booking:</strong>\n\n<strong>Email:</strong>\n• Check inbox and spam folders\n• Search for airline/hotel name\n• Search for \"confirmation\" or \"itinerary\"\n\n<strong>Airline/Hotel Website:</strong>\n1. Go to \"Manage Booking\" or \"My Trips\"\n2. Enter confirmation code + last name\n3. View full itinerary\n\n<strong>Booking Site (Expedia, etc.):</strong>\n1. Log into your account\n2. Go to \"My Trips\" or \"My Bookings\"\n3. Find by date or destination\n\n<strong>MilesTour Bookings:</strong>\n1. Log into your MilesTour account\n2. Go to \"My Bookings\" in dashboard\n3. View, modify, or print itinerary\n\n<strong>Can't Find It?</strong>\n• Check credit card statement for merchant name\n• Call airline/hotel with travel dates + name\n• Check if booking was made in someone else's name",
                'sort_order' => 110,
            ],
            [
                'category' => 'bookings',
                'question' => "I didn't receive my confirmation email. What should I do?",
                'answer' => "<strong>Check These First:</strong>\n1. Spam/Junk folder\n2. Promotions tab (Gmail)\n3. Search all folders for airline/hotel name\n4. Check if correct email was used\n\n<strong>How to Resend:</strong>\n\n<strong>From Airline/Hotel:</strong>\n1. Go to Manage Booking page\n2. Enter booking reference + last name\n3. Look for \"Resend confirmation\" option\n\n<strong>From MilesTour:</strong>\n1. Log into your account\n2. Go to My Bookings\n3. Click \"Resend confirmation email\"\n\n<strong>Still No Email?</strong>\n• Call airline/hotel directly\n• Provide name, dates, and payment method used\n• They can confirm booking and send email\n\n<strong>Booking Not Found?</strong>\n• Payment may not have processed\n• Check credit card statement\n• Re-book if necessary",
                'sort_order' => 111,
            ],
            [
                'category' => 'bookings',
                'question' => 'What payment methods do you accept?',
                'answer' => "<strong>Credit & Debit Cards:</strong>\n• Visa\n• Mastercard\n• American Express\n• Discover\n\n<strong>Digital Wallets:</strong>\n• Apple Pay\n• Google Pay\n• PayPal\n\n<strong>Mobile Money (Select Regions):</strong>\n• M-Pesa\n• Airtel Money\n• MTN Mobile Money\n\n<strong>Other Options:</strong>\n• Bank transfer (select bookings)\n• Gift cards (where available)\n• Points/Miles redemption\n\n<strong>Payment Security:</strong>\n• All transactions are encrypted\n• PCI-DSS compliant\n• 3D Secure verification\n• Fraud monitoring\n\n<strong>Currency:</strong>\n• Multiple currencies supported\n• Exchange rates shown at booking\n• Some cards charge foreign transaction fees",
                'sort_order' => 112,
            ],
            [
                'category' => 'bookings',
                'question' => 'Is my payment and personal information secure?',
                'answer' => "<strong>Our Security Measures:</strong>\n\n<strong>Payment Security:</strong>\n• 256-bit SSL encryption\n• PCI-DSS Level 1 compliant\n• Secure payment gateways\n• No storage of full card numbers\n\n<strong>Data Protection:</strong>\n• GDPR compliant\n• Data encryption at rest\n• Regular security audits\n• Limited employee access\n\n<strong>Account Security:</strong>\n• Two-factor authentication available\n• Secure password requirements\n• Session timeout protection\n• Login notifications\n\n<strong>Your Responsibility:</strong>\n• Use strong, unique passwords\n• Don't share login credentials\n• Log out on shared devices\n• Report suspicious activity\n\n<strong>If You Suspect Fraud:</strong>\n1. Contact us immediately\n2. Change your password\n3. Monitor your accounts\n4. Contact your bank if needed",
                'sort_order' => 113,
            ],

            // =============================================
            // TRAVEL CREDITS & REWARDS
            // =============================================
            [
                'category' => 'rewards',
                'question' => 'How do travel credits work?',
                'answer' => "<strong>What Are Travel Credits?</strong>\n• Issued when you cancel a non-refundable booking\n• Given as compensation for service issues\n• Promotional offers and rewards\n\n<strong>How to Use:</strong>\n1. Select credit as payment method at checkout\n2. Enter credit code or select from wallet\n3. Apply to booking (covers partial or full amount)\n4. Pay remaining balance with card\n\n<strong>Credit Policies:</strong>\n• Expiration: Usually 12-24 months\n• Transferable: Usually no (name-specific)\n• Combinable: Often can't combine multiple credits\n• Booking type: May be restricted (flights only, etc.)\n\n<strong>Where to Find Your Credits:</strong>\n• Account dashboard > \"Credits\" or \"Wallet\"\n• Original cancellation email\n• Customer service can look up\n\n<strong>Tips:</strong>\n• Track expiration dates\n• Use before they expire (usually non-extendable)\n• Read terms for restrictions",
                'sort_order' => 120,
            ],
            [
                'category' => 'rewards',
                'question' => 'How does your loyalty rewards program work?',
                'answer' => "<strong>Earning Points:</strong>\n• Flights: 1 point per \$1 spent\n• Hotels: 1 point per \$1 spent\n• Cars: 1 point per \$1 spent\n• Tours: 1 point per \$1 spent\n• Bonus points on promotions\n\n<strong>Membership Tiers:</strong>\n• <strong>Basic</strong>: 0-4,999 points\n• <strong>Silver</strong>: 5,000-14,999 points\n• <strong>Gold</strong>: 15,000-29,999 points\n• <strong>Platinum</strong>: 30,000+ points\n\n<strong>Tier Benefits:</strong>\n• Silver: 10% bonus points, priority support\n• Gold: 25% bonus points, free seat selection, lounge access\n• Platinum: 50% bonus points, upgrades, exclusive deals\n\n<strong>Redeeming Points:</strong>\n• 100 points = \$1 credit\n• Use towards any booking\n• Combine with other payment methods\n\n<strong>Points Expiration:</strong>\n• Points valid for 24 months\n• Activity extends expiration\n• Check balance in account",
                'sort_order' => 121,
            ],

            // =============================================
            // SUPPORT & CONTACT
            // =============================================
            [
                'category' => 'support',
                'question' => 'How do I contact customer support?',
                'answer' => "<strong>Contact Options:</strong>\n\n<strong>Live Chat:</strong>\n• Available on website and app\n• 24/7 support\n• Fastest response\n\n<strong>Phone Support:</strong>\n• Toll-free: 1-800-XXX-XXXX\n• International: +1-XXX-XXX-XXXX\n• Available 24/7\n\n<strong>Email:</strong>\n• support@milestour.com\n• Response within 24 hours\n• Best for non-urgent inquiries\n\n<strong>Social Media:</strong>\n• Twitter: @MilesTourHelp\n• Facebook: /MilesTour\n• Response within hours\n\n<strong>Self-Service:</strong>\n• Help Center articles\n• Manage Booking online\n• FAQ section\n\n<strong>Tips:</strong>\n• Have booking reference ready\n• Be specific about your issue\n• Note agent name and time for reference\n• Urgent issues: Call or chat",
                'sort_order' => 130,
            ],
            [
                'category' => 'support',
                'question' => 'What should I do in an emergency while traveling?',
                'answer' => "<strong>Immediate Emergencies (911 situations):</strong>\n• Call local emergency services\n• US: 911 | EU: 112 | UK: 999\n• Then contact us for rebooking assistance\n\n<strong>Travel Emergencies:</strong>\n• 24/7 Emergency Line: +1-XXX-XXX-XXXX\n• For: Stranded, missed connections, urgent changes\n• We can: Rebook flights, extend hotels, arrange transport\n\n<strong>Medical Emergencies:</strong>\n• Seek medical attention first\n• Contact travel insurance provider\n• Keep all receipts and documentation\n• We can help find English-speaking doctors\n\n<strong>Lost/Stolen Passport:</strong>\n1. File police report\n2. Contact nearest embassy/consulate\n3. Get emergency travel document\n4. We can assist with rebooking if needed\n\n<strong>Before You Travel:</strong>\n• Save emergency numbers in phone\n• Register with your embassy\n• Share itinerary with family\n• Know insurance policy details",
                'sort_order' => 131,
            ],

            // =============================================
            // GENERAL TRAVEL TIPS
            // =============================================
            [
                'category' => 'general',
                'question' => 'What types of travel do you offer?',
                'answer' => "<strong>Our Travel Services:</strong>\n\n<strong>Flights:</strong>\n• Domestic and international\n• Economy, business, first class\n• One-way, round-trip, multi-city\n• Multiple airlines compared\n\n<strong>Hotels & Stays:</strong>\n• Hotels (budget to luxury)\n• Resorts and all-inclusive\n• Vacation rentals\n• Airbnbs and apartments\n\n<strong>Transportation:</strong>\n• Car rentals worldwide\n• Airport transfers\n• Train tickets\n• Bus passes\n\n<strong>Experiences:</strong>\n• Tours and activities\n• Day trips\n• Cruise packages\n• Adventure travel\n\n<strong>Packages:</strong>\n• Flight + hotel bundles\n• Complete vacation packages\n• Group travel deals\n• Custom itineraries\n\n<strong>Why Book With Us:</strong>\n• Best price guarantee\n• 24/7 customer support\n• Easy booking and changes\n• Rewards program",
                'sort_order' => 140,
            ],
            [
                'category' => 'general',
                'question' => 'Do you offer travel insurance?',
                'answer' => "<strong>Travel Insurance Options:</strong>\n\n<strong>Trip Cancellation:</strong>\n• Reimburses prepaid costs\n• Covers illness, emergency, job loss\n• Usually 100% of trip cost\n\n<strong>Medical Coverage:</strong>\n• Emergency medical treatment\n• Medical evacuation\n• Coverage: \$50,000-\$500,000+\n\n<strong>Travel Delay:</strong>\n• Meals, hotel for long delays\n• Missed connection coverage\n• Typically after 6-12 hour delay\n\n<strong>Baggage Protection:</strong>\n• Lost, stolen, damaged luggage\n• Delayed baggage expenses\n• Coverage: \$500-\$2,500\n\n<strong>Cancel for Any Reason (CFAR):</strong>\n• Cancel for ANY reason\n• 50-75% reimbursement\n• Must buy within 14-21 days of deposit\n• Premium option (40-60% more)\n\n<strong>Tips:</strong>\n• Buy early for best coverage\n• Read exclusions carefully\n• Check credit card travel benefits\n• Compare multiple providers",
                'sort_order' => 141,
            ],
            [
                'category' => 'general',
                'question' => 'How do I book for a group?',
                'answer' => "<strong>Group Travel Services:</strong>\n\n<strong>What Qualifies as Group:</strong>\n• 10+ passengers (flights)\n• 5+ rooms (hotels)\n• 8+ guests (tours)\n\n<strong>Benefits of Group Booking:</strong>\n• Discounted rates\n• Flexible payment plans\n• Dedicated group coordinator\n• Room/seat blocking\n• Custom itineraries\n\n<strong>How to Request:</strong>\n1. Fill out group inquiry form\n2. Provide travel dates and size\n3. Receive custom quote\n4. Review and confirm\n\n<strong>Types of Groups:</strong>\n• Corporate/business travel\n• Weddings and events\n• School/educational trips\n• Sports teams\n• Family reunions\n• Religious pilgrimages\n\n<strong>Contact:</strong>\n• Email: groups@milestour.com\n• Phone: 1-800-XXX-XXXX ext. 2\n• Response within 24-48 hours\n\n<strong>Tips:</strong>\n• Book 3-6 months in advance\n• Collect passport info early\n• Have point of contact for group",
                'sort_order' => 142,
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'category' => $faq['category'],
                    'sort_order' => $faq['sort_order'],
                    'is_active' => true,
                    'hotel_id' => null,
                ]
            );
        }

        $this->command->info('FAQ seeder completed. ' . count($faqs) . ' FAQs seeded.');
    }
}

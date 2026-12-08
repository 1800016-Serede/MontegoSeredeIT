<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;
use App\Models\Setting;

class TravelInfoFaqSeeder extends Seeder
{
    /**
     * Seed the database with Travel Info FAQ content.
     * Categories: booking, bags, requirements, traveling-together
     */
    public function run(): void
    {
        // Fetch dynamic contact info from settings
        $contactEmail = Setting::getValue('header_email', 'info@milestour.com');
        $contactPhone = Setting::getValue('header_phone', '+254 7927 24009');
        
        $faqs = [
            // =============================================
            // BOOKING TRAVEL - OUR FARES
            // =============================================
            [
                'category' => 'booking',
                'question' => 'What are our fare types and pricing options?',
                'answer' => "<strong>Our Fares Overview:</strong>\n\n<strong>Basic Economy:</strong>\n• Lowest price available\n• Limited seat selection\n• No changes or refunds\n• Carry-on may be extra\n\n<strong>Main Cabin / Economy:</strong>\n• Standard amenities included\n• Seat selection available\n• Changes allowed with fee\n• Standard carry-on and personal item\n\n<strong>Premium Economy:</strong>\n• Extra legroom\n• Priority boarding\n• Enhanced meal service\n• Free changes\n\n<strong>Business Class:</strong>\n• Lie-flat seats on long-haul\n• Premium dining\n• Lounge access\n• Priority everything\n• Flexible booking\n\n<strong>First Class:</strong>\n• Ultimate luxury experience\n• Private suites on select flights\n• Dedicated concierge\n• Chauffeur service (select routes)\n• Full flexibility",
                'sort_order' => 100,
            ],
            [
                'category' => 'booking',
                'question' => 'How do I find the best fares?',
                'answer' => "<strong>Tips for Finding Best Fares:</strong>\n\n<strong>Timing:</strong>\n• Book 2-3 months ahead for domestic\n• Book 3-6 months ahead for international\n• Tuesday/Wednesday often have lower prices\n• Avoid booking last minute\n\n<strong>Flexibility Helps:</strong>\n• Be flexible with dates (+/- 3 days)\n• Consider nearby airports\n• Red-eye flights often cheaper\n• Mid-week travel saves money\n\n<strong>Use Our Tools:</strong>\n• Set fare alerts for routes you watch\n• Check our deals page regularly\n• Compare one-way vs round-trip\n• Look at package deals (flight + hotel)\n\n<strong>Membership Benefits:</strong>\n• Sign up for our newsletter for exclusive deals\n• Elite members get additional discounts\n• Use reward points for upgrades",
                'sort_order' => 101,
            ],
            [
                'category' => 'booking',
                'question' => 'What is included in the fare price?',
                'answer' => "<strong>Included in All Fares:</strong>\n• One personal item (purse, laptop bag)\n• In-flight entertainment\n• Non-alcoholic beverages\n• Snacks on flights 2+ hours\n• Safety and emergency equipment\n\n<strong>Varies by Fare Class:</strong>\n\n<strong>Basic:</strong>\n• Personal item only\n• Seat assigned at check-in\n\n<strong>Standard:</strong>\n• + Carry-on bag\n• + Advance seat selection\n• + Flight changes (with fee)\n\n<strong>Premium:</strong>\n• + Checked bag included\n• + Priority boarding\n• + Extra legroom\n• + Free changes\n\n<strong>Business/First:</strong>\n• + Multiple checked bags\n• + Lounge access\n• + Premium meals\n• + Full flexibility\n\n<strong>Always Check:</strong>\nExact inclusions at time of booking as they vary by airline and route.",
                'sort_order' => 102,
            ],

            // =============================================
            // BOOKING TRAVEL - GROUND TRANSFERS
            // =============================================
            [
                'category' => 'booking',
                'question' => 'What ground transfer options are available?',
                'answer' => "<strong>Ground Transfers We Offer:</strong>\n\n<strong>Airport Shuttle:</strong>\n• Shared van service\n• Economical option\n• Multiple stops possible\n• Book 24+ hours ahead\n\n<strong>Private Car Service:</strong>\n• Door-to-door service\n• Professional drivers\n• Meet and greet available\n• Child seats on request\n\n<strong>Luxury Transfers:</strong>\n• Premium vehicles (Mercedes, BMW)\n• Complimentary water and WiFi\n• Flight monitoring included\n• Executive service\n\n<strong>Group Transportation:</strong>\n• Minivans (up to 7 passengers)\n• Mini-buses (up to 14 passengers)\n• Full coaches for large groups\n\n<strong>Popular Routes:</strong>\n• Airport to hotel\n• Hotel to cruise port\n• Inter-city transfers\n• Day trip transportation",
                'sort_order' => 103,
            ],
            [
                'category' => 'booking',
                'question' => 'How do I book ground transfers?',
                'answer' => "<strong>Booking Ground Transfers:</strong>\n\n<strong>When Booking Your Trip:</strong>\n• Add transfers during flight/hotel checkout\n• Often discounted when bundled\n• Automatically synced with your itinerary\n\n<strong>After Booking:</strong>\n• Go to 'Manage My Trip'\n• Select 'Add Ground Transfer'\n• Enter pickup and dropoff locations\n• Choose vehicle type\n• Confirm booking\n\n<strong>Information Needed:</strong>\n• Flight number and arrival time\n• Number of passengers\n• Luggage count\n• Hotel or destination address\n• Special requirements (child seats, wheelchair)\n\n<strong>Important Notes:</strong>\n• Book at least 24 hours in advance\n• Free cancellation up to 24 hours before\n• Driver will monitor your flight\n• Contact details sent via email\n• 24/7 support available",
                'sort_order' => 104,
            ],

            // =============================================
            // BOOKING TRAVEL - GROUP BOOKINGS
            // =============================================
            [
                'category' => 'booking',
                'question' => 'How do I make a group booking?',
                'answer' => "<strong>Group Bookings (10+ Travelers):</strong>\n\n<strong>Benefits of Group Booking:</strong>\n• Special group rates\n• Flexible payment options\n• Dedicated group coordinator\n• Hold seats without full payment\n• Add/change names before deadline\n\n<strong>How to Book:</strong>\n1. Submit group request form\n2. Provide travel dates and destination\n3. Estimated number of travelers\n4. Receive custom quote within 48 hours\n5. Accept quote and pay deposit\n6. Finalize names before deadline\n\n<strong>Group Types We Handle:</strong>\n• Corporate travel\n• Destination weddings\n• Family reunions\n• Sports teams\n• School trips\n• Church groups\n• Tour groups\n\n<strong>Contact Us:</strong>\n• Email: {$contactEmail}\n• Phone: {$contactPhone}\n• Minimum: 10 passengers same flight",
                'sort_order' => 105,
            ],
            [
                'category' => 'booking',
                'question' => 'What are the payment terms for group bookings?',
                'answer' => "<strong>Group Booking Payment Terms:</strong>\n\n<strong>Deposit Requirements:</strong>\n• 10% non-refundable deposit to confirm\n• Due within 7 days of accepting quote\n• Holds your group rate and seats\n\n<strong>Payment Schedule:</strong>\n• Deposit: At booking\n• 50% due: 90 days before departure\n• Final payment: 45 days before departure\n• Name changes: Until 30 days before\n\n<strong>Payment Methods:</strong>\n• Credit/Debit cards\n• Bank transfer\n• Payment plans available\n• Individual payments accepted\n\n<strong>Cancellation Policy:</strong>\n• 90+ days: Deposit forfeited\n• 60-89 days: 50% penalty\n• 30-59 days: 75% penalty\n• Under 30 days: 100% penalty\n\n<strong>Note:</strong> Special terms may apply for peak season travel. Contact your group coordinator for details.",
                'sort_order' => 106,
            ],

            // =============================================
            // BAG INFO - CARRY-ON BAGS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What are the carry-on bag size and weight limits?',
                'answer' => "<strong>Carry-On Bags Guidelines:</strong>\n\n<strong>Standard Dimensions:</strong>\n• Size: 22\" x 14\" x 9\" (56 x 36 x 23 cm)\n• Includes handles and wheels\n• Must fit in overhead bin\n\n<strong>Weight Limits (varies by airline):</strong>\n• Most airlines: 7-10 kg (15-22 lbs)\n• Some budget airlines: 5-7 kg\n• Business/First: Up to 14 kg\n\n<strong>Personal Item:</strong>\n• Size: 18\" x 14\" x 8\" (fits under seat)\n• Examples: Purse, laptop bag, small backpack\n• Always included in fare\n\n<strong>Pro Tips:</strong>\n• Weigh your bag at home\n• Use a soft-sided bag for flexibility\n• Pack heavy items in personal item\n• Wear your heaviest jacket/shoes\n\n<strong>Budget Airlines Warning:</strong>\nSome budget carriers charge extra for ANY carry-on bag. Only a small personal item may be included. Check before you fly!",
                'sort_order' => 110,
            ],
            [
                'category' => 'bags',
                'question' => 'What can I pack in my carry-on bag?',
                'answer' => "<strong>Carry-On Packing Guide:</strong>\n\n<strong>Always Pack in Carry-On:</strong>\n• Medications and prescriptions\n• Valuables (jewelry, electronics)\n• Important documents\n• One change of clothes\n• Phone chargers\n• Laptop and tablets\n• Keys\n\n<strong>Liquids Rule (3-1-1):</strong>\n• 3.4 oz (100ml) containers max\n• 1 quart-sized clear bag\n• 1 bag per passenger\n• Exceptions: Baby formula, medications\n\n<strong>Electronics:</strong>\n• Laptops must come out at security\n• Tablets and e-readers OK in bag\n• Spare batteries in carry-on only\n• Power banks under 100Wh allowed\n\n<strong>Allowed Items:</strong>\n• Food (solid items)\n• Books and magazines\n• Travel pillow and blanket\n• Headphones\n• Small scissors (under 4\")",
                'sort_order' => 111,
            ],

            // =============================================
            // BAG INFO - CHECKED BAGS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What are the checked bag allowances and fees?',
                'answer' => "<strong>Checked Baggage Information:</strong>\n\n<strong>Standard Allowance:</strong>\n• Size: 62 linear inches (158 cm) total\n• Weight: 50 lbs (23 kg) typically\n• Number varies by fare class\n\n<strong>Typical Fees (one-way):</strong>\n• 1st bag: \$30-35 (free on premium fares)\n• 2nd bag: \$40-45\n• Additional bags: \$100-150 each\n\n<strong>By Class:</strong>\n• Basic Economy: Usually none included\n• Main Cabin: 0-1 bag included\n• Premium Economy: 1-2 bags included\n• Business: 2 bags included\n• First Class: 3 bags included\n\n<strong>Overweight/Oversize Fees:</strong>\n• 51-70 lbs: +\$100\n• 71-100 lbs: +\$200\n• Oversized (63-80\"): +\$100\n\n<strong>Save Money:</strong>\n• Pay online in advance (save \$5-10)\n• Use airline credit cards (free bags)\n• Check elite status benefits",
                'sort_order' => 112,
            ],
            [
                'category' => 'bags',
                'question' => 'How do I add checked bags to my booking?',
                'answer' => "<strong>Adding Checked Bags:</strong>\n\n<strong>When Booking:</strong>\n• Add bags during checkout\n• Usually cheapest option\n• Automatically included in your itinerary\n\n<strong>After Booking:</strong>\n1. Go to 'Manage My Trip'\n2. Select your booking\n3. Click 'Add Baggage'\n4. Select number of bags\n5. Pay and receive confirmation\n\n<strong>At the Airport:</strong>\n• Can add at check-in kiosk\n• Or at airline counter\n• Usually most expensive option\n• Subject to availability\n\n<strong>Best Practices:</strong>\n• Add bags at least 24 hours before\n• Online prices are usually lower\n• Check if bags included in your fare first\n• Consider upgrading fare vs adding bags\n\n<strong>Bag Tags:</strong>\n• Print at home or airport kiosk\n• Some airports have bag drop\n• Keep receipt until you collect bags",
                'sort_order' => 113,
            ],

            // =============================================
            // BAG INFO - PROHIBITED ITEMS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What items are prohibited on flights?',
                'answer' => "<strong>Prohibited Items List:</strong>\n\n<strong>Never Allowed (Carry-On OR Checked):</strong>\n• Explosives and fireworks\n• Flammable items (gasoline, lighter fluid)\n• Compressed gases (except small aerosols)\n• Poisons and toxic substances\n• Infectious materials\n• Radioactive materials\n• Corrosives (acids, batteries with acid)\n\n<strong>Not in Carry-On (OK in Checked):</strong>\n• Sharp objects (knives, razor blades)\n• Sporting equipment (bats, clubs, sticks)\n• Tools over 7 inches\n• Guns and ammunition (with declaration)\n• Martial arts weapons\n• Large scissors\n\n<strong>Lithium Batteries:</strong>\n• Under 100Wh: Carry-on OK\n• 100-160Wh: Airline approval needed\n• Over 160Wh: Not allowed\n• Spare batteries: Carry-on only\n\n<strong>Questions?</strong>\nContact TSA (US) or your local aviation authority for full guidelines.",
                'sort_order' => 114,
            ],
            [
                'category' => 'bags',
                'question' => 'Can I bring food and drinks on the plane?',
                'answer' => "<strong>Food and Drinks on Flights:</strong>\n\n<strong>Solid Foods - YES:</strong>\n• Sandwiches and wraps\n• Fruits and vegetables\n• Snacks (chips, crackers, nuts)\n• Candy and chocolate\n• Baked goods\n• Meal prep containers\n\n<strong>Liquids - RESTRICTIONS:</strong>\n• Follow 3-1-1 rule (3.4oz containers)\n• Exceptions for baby food/formula\n• Frozen items OK if fully frozen\n• Purchased after security is unlimited\n\n<strong>Special Items:</strong>\n• Ice packs must be frozen solid\n• Live seafood - check with airline\n• Alcohol purchased at duty free - OK\n• Fresh meat/fish - may have restrictions\n\n<strong>International Flights:</strong>\n• Meat and produce may be restricted\n• Check destination country rules\n• Declare all food at customs\n• Some items will be confiscated\n\n<strong>Tip:</strong> Bring an empty water bottle and fill after security!",
                'sort_order' => 115,
            ],

            // =============================================
            // BAG INFO - BAG CLAIMS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What do I do if my bag is lost or delayed?',
                'answer' => "<strong>Lost or Delayed Baggage Procedure:</strong>\n\n<strong>Immediate Steps:</strong>\n1. DO NOT leave the airport yet\n2. Go to airline baggage service desk\n3. File a Property Irregularity Report (PIR)\n4. Get your PIR reference number\n5. Provide delivery address for when found\n\n<strong>Information to Have Ready:</strong>\n• Baggage claim ticket\n• Booking confirmation\n• Description of bag (color, brand, size)\n• Contents description\n• Contact phone number\n• Delivery address\n\n<strong>Reimbursement for Essentials:</strong>\n• Keep ALL receipts\n• Airlines cover reasonable necessities\n• Toiletries, underwear, basic clothing\n• Usually \$50-100 per day limit\n• Save receipts for reimbursement\n\n<strong>Tracking Your Bag:</strong>\n• Use airline app or website\n• Call baggage hotline with PIR number\n• Most bags found within 24-48 hours",
                'sort_order' => 116,
            ],
            [
                'category' => 'bags',
                'question' => 'How do I file a claim for damaged or lost baggage?',
                'answer' => "<strong>Filing a Baggage Claim:</strong>\n\n<strong>For Damaged Bags:</strong>\n1. Report immediately at airport\n2. Show damage to agent\n3. Take photos of damage\n4. Complete damage report form\n5. Keep your claim number\n\n<strong>For Lost Bags (after search period):</strong>\n1. Airline searches for 21 days (international)\n2. If not found, file formal claim\n3. Provide contents inventory\n4. Include purchase receipts if available\n5. Submit within time limit (varies by airline)\n\n<strong>Compensation Limits:</strong>\n• International: Up to ~\$3,800 (Montreal Convention)\n• Domestic US: Up to ~\$3,800\n• Higher with declared value\n\n<strong>What to Include in Claim:</strong>\n• Detailed contents list\n• Value/age of items\n• Photos if available\n• Original receipts (helpful)\n• PIR number\n\n<strong>Processing Time:</strong>\n• Usually 4-8 weeks\n• Payment by check or card refund",
                'sort_order' => 117,
            ],

            // =============================================
            // TRAVEL REQUIREMENTS - INTERNATIONAL TRAVEL
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What documents do I need for international travel?',
                'answer' => "<strong>International Travel Documents:</strong>\n\n<strong>Essential Documents:</strong>\n• Valid passport (6+ months validity)\n• Visa (if required for destination)\n• Return/onward ticket proof\n• Travel insurance documents\n• Hotel reservations\n\n<strong>Passport Requirements:</strong>\n• Must be valid 6 months beyond travel dates\n• Must have blank pages for stamps\n• Name must match ticket exactly\n• Check condition (no significant damage)\n\n<strong>Visa Requirements:</strong>\n• Check destination country requirements\n• Apply well in advance (6-8 weeks)\n• Some countries offer visa on arrival\n• Some allow visa-free entry\n• E-visas available for many destinations\n\n<strong>Additional Documents May Include:</strong>\n• Yellow fever certificate\n• COVID-19 related documents (if applicable)\n• Travel authorization (ESTA, eTA, etc.)\n• Invitation letters\n• Proof of sufficient funds\n\n<strong>Always Check:</strong>\nDestination country's embassy website for current requirements.",
                'sort_order' => 120,
            ],
            [
                'category' => 'requirements',
                'question' => 'What health requirements apply to international travel?',
                'answer' => "<strong>Health Requirements for Travel:</strong>\n\n<strong>Vaccinations:</strong>\n• Some required (Yellow Fever for certain countries)\n• Others recommended (Hepatitis, Typhoid, etc.)\n• Check CDC/WHO recommendations\n• Get vaccinations 4-6 weeks before travel\n• Carry vaccination records\n\n<strong>Travel Health Kit:</strong>\n• Prescription medications (original containers)\n• Doctor's letter for controlled substances\n• Basic first aid supplies\n• Insect repellent\n• Sunscreen\n• Hand sanitizer\n\n<strong>Destination-Specific:</strong>\n• Malaria prophylaxis (Africa, Asia, S. America)\n• Altitude sickness prevention (high elevation)\n• Water purification (developing regions)\n\n<strong>Travel Insurance Should Cover:</strong>\n• Medical emergencies abroad\n• Medical evacuation\n• Trip interruption for illness\n• Pre-existing conditions (check policy)\n\n<strong>Resources:</strong>\n• CDC: wwwnc.cdc.gov/travel\n• WHO: www.who.int/travel-advice",
                'sort_order' => 121,
            ],

            // =============================================
            // TRAVEL REQUIREMENTS - IMMIGRATION FORMS
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What immigration forms do I need to complete?',
                'answer' => "<strong>Common Immigration Forms:</strong>\n\n<strong>Arriving in the US:</strong>\n• Customs Declaration (Form 6059B)\n• Given on plane or at kiosk\n• List items you're bringing in\n• Report currency over \$10,000\n\n<strong>US ESTA (Visa Waiver):</strong>\n• Apply online before travel\n• Valid for 2 years\n• Cost: \$21\n• For VWP countries only\n\n<strong>Arriving in UK:</strong>\n• Landing card (may be required)\n• ETA (Electronic Travel Authorization) coming soon\n\n<strong>Arriving in EU:</strong>\n• ETIAS (coming soon for visa-free countries)\n• No current form required for most\n\n<strong>Arriving in Canada:</strong>\n• eTA required for visa-exempt countries\n• Cost: CAD \$7\n• Valid for 5 years\n\n<strong>Tips:</strong>\n• Complete forms accurately\n• Bring a pen for paper forms\n• Know your accommodation address\n• Have return ticket information handy\n• Be honest about goods you're carrying",
                'sort_order' => 122,
            ],
            [
                'category' => 'requirements',
                'question' => 'What should I declare at customs?',
                'answer' => "<strong>Customs Declaration Guide:</strong>\n\n<strong>Always Declare:</strong>\n• Currency over \$10,000 (or equivalent)\n• Commercial goods/samples\n• Gifts over the duty-free limit\n• Food products (meat, fruits, vegetables)\n• Plants and plant products\n• Animals or animal products\n• Medications (especially controlled)\n\n<strong>Duty-Free Allowances (US Example):</strong>\n• Personal goods: \$800 (returning US residents)\n• Alcohol: 1 liter (if 21+)\n• Cigarettes: 200\n• Gifts: Included in \$800 limit\n\n<strong>Prohibited Items:</strong>\n• Illegal drugs\n• Counterfeit goods\n• Endangered wildlife products\n• Certain foods (varies by country)\n• Weapons (undeclared)\n\n<strong>Consequences of Not Declaring:</strong>\n• Fines and penalties\n• Seizure of goods\n• Criminal charges possible\n• Future travel complications\n\n<strong>When in Doubt:</strong>\nDeclare it! Honest mistakes are treated leniently. Hiding items is a serious offense.",
                'sort_order' => 123,
            ],

            // =============================================
            // TRAVEL REQUIREMENTS - REAL ID
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What is REAL ID and do I need one?',
                'answer' => "<strong>REAL ID Information:</strong>\n\n<strong>What is REAL ID?</strong>\n• Federal security standard for IDs\n• Required for domestic US flights (starting May 2025)\n• Required for federal facilities\n• Issued by your state DMV\n• Has star marking in corner\n\n<strong>Do You Need It?</strong>\n• For domestic US flights: YES (after deadline)\n• For international flights: NO (use passport)\n• For everyday identification: Regular ID still works\n\n<strong>Alternatives to REAL ID for Flying:</strong>\n• US Passport or Passport Card\n• DHS Trusted Traveler cards (Global Entry, TSA PreCheck)\n• US Military ID\n• Some tribal IDs\n• State Enhanced Driver's License\n\n<strong>How to Get REAL ID:</strong>\n1. Check if your state offers it\n2. Gather required documents\n3. Visit DMV in person\n4. Pay applicable fee\n5. Receive REAL ID compliant license\n\n<strong>Required Documents:</strong>\n• Proof of identity (passport, birth certificate)\n• Proof of SSN\n• Two proofs of residency\n• Proof of legal name change (if applicable)",
                'sort_order' => 124,
            ],
            [
                'category' => 'requirements',
                'question' => 'What ID do I need to fly domestically?',
                'answer' => "<strong>Acceptable IDs for Domestic US Flights:</strong>\n\n<strong>Standard Acceptable IDs:</strong>\n• REAL ID compliant driver's license\n• US Passport or Passport Card\n• DHS Trusted Traveler Card\n• US Military ID (active duty)\n• Permanent Resident Card\n• Border Crossing Card\n• USCIS Employment Authorization\n\n<strong>State IDs (Check REAL ID Compliance):</strong>\n• Driver's license\n• State-issued ID card\n• Enhanced Driver's License (border states)\n\n<strong>Other Accepted IDs:</strong>\n• Tribal ID (some federally recognized)\n• Canadian provincial license\n• Foreign government passport\n• Transportation Worker ID (TWIC)\n\n<strong>Forgot Your ID?</strong>\n• TSA may use identity verification process\n• Expect delays and additional screening\n• Not guaranteed to board\n• Arrive extra early\n\n<strong>For Children:</strong>\n• Under 18: No ID required for domestic\n• Must travel with adult\n• School ID recommended but not required",
                'sort_order' => 125,
            ],

            // =============================================
            // TRAVELING TOGETHER - GROUP TRAVEL
            // =============================================
            [
                'category' => 'traveling-together',
                'question' => 'How do I plan and book group travel?',
                'answer' => "<strong>Group Travel Planning Guide:</strong>\n\n<strong>Getting Started:</strong>\n• Choose a group leader/coordinator\n• Survey group for dates and budget\n• Determine destination preferences\n• Set booking deadline for members\n\n<strong>Benefits of Group Booking (10+):</strong>\n• Special group rates\n• Flexible payment plans\n• Hold seats without names\n• Dedicated support agent\n• Potential perks (free seats, upgrades)\n\n<strong>Planning Timeline:</strong>\n• 6-12 months ahead: Start planning\n• 3-6 months: Lock in dates and book\n• 2-3 months: Collect passenger details\n• 1 month: Final payments due\n• 2 weeks: Confirm all arrangements\n\n<strong>Tips for Success:</strong>\n• Use shared docs for coordination\n• Set clear deadlines\n• Collect deposits early\n• Book activities in advance\n• Have backup plans\n• Create a group chat\n\n<strong>Contact Us:</strong>\nFor groups of 10+, email {$contactEmail} or call {$contactPhone}",
                'sort_order' => 130,
            ],
            [
                'category' => 'traveling-together',
                'question' => 'How do I ensure my group sits together?',
                'answer' => "<strong>Sitting Together on Flights:</strong>\n\n<strong>Best Strategies:</strong>\n• Book early (more seat availability)\n• Book together in one transaction\n• Select seats immediately after booking\n• Consider paying for seat selection\n• Check in exactly at 24-hour mark\n\n<strong>Group Seating Options:</strong>\n• Book consecutive seats in same row\n• Book window and aisle (middle often stays empty)\n• Request adjacent rows\n• Ask gate agent at boarding\n\n<strong>Airlines and Families:</strong>\n• Many airlines try to seat families together\n• Children under 13 usually seated with adult\n• DOT requires airlines to seat kids with adults (no fee)\n\n<strong>If Seats Aren't Together:</strong>\n• Ask politely at gate\n• Offer to swap with other passengers\n• Middle seats easier to swap for\n• Gate agents have some flexibility\n\n<strong>Upgrading for Groups:</strong>\n• Business/First often has more availability\n• Consider splitting group if necessary\n• Premium economy may help",
                'sort_order' => 131,
            ],

            // =============================================
            // TRAVELING TOGETHER - TRAVELING WITH KIDS
            // =============================================
            [
                'category' => 'traveling-together',
                'question' => 'What should I know about flying with children?',
                'answer' => "<strong>Flying with Kids Complete Guide:</strong>\n\n<strong>Infants (Under 2):</strong>\n• Can sit on lap (free or small fee)\n• FAA-approved car seat recommended\n• Bassinets on long-haul (request ahead)\n• Bring more supplies than you think\n\n<strong>Toddlers (2-5):</strong>\n• Must have own seat\n• Car seat or CARES harness recommended\n• Aisle seat for bathroom access\n• Pack snacks and entertainment\n\n<strong>Older Children (6-12):</strong>\n• Window seat for distraction\n• Download movies/games before flight\n• Pack activity bag\n• Let them help with their bag\n\n<strong>Packing Checklist:</strong>\n• Diapers and wipes (extras!)\n• Change of clothes (for you and child)\n• Favorite toy/comfort item\n• Snacks and drinks\n• Entertainment devices\n• Headphones (kid-sized)\n• Medications\n\n<strong>Pro Tips:</strong>\n• Book flights around nap time\n• Feed during takeoff/landing (ear pressure)\n• Let kids burn energy before boarding\n• Gate check stroller",
                'sort_order' => 132,
            ],
            [
                'category' => 'traveling-together',
                'question' => 'What special services are available for families?',
                'answer' => "<strong>Family-Friendly Services:</strong>\n\n<strong>At the Airport:</strong>\n• Family lanes at security (some airports)\n• Kids' play areas in terminals\n• Family restrooms\n• Nursing rooms (many airports)\n• Stroller gate check (free)\n\n<strong>On the Plane:</strong>\n• Bassinets for long flights\n• Kids' meals (request in advance)\n• Activity packs on some airlines\n• Kid-friendly entertainment\n• Blankets and pillows\n\n<strong>Priority Boarding:</strong>\n• Most airlines offer family pre-boarding\n• Usually after First/Business but before general\n• Take advantage to get settled\n• Store bags and set up distractions\n\n<strong>Unaccompanied Minors:</strong>\n• Available for ages 5-14 typically\n• Dedicated staff throughout journey\n• Fee: \$100-150 each way\n• Cannot book on connecting flights (varies)\n\n<strong>Request in Advance:</strong>\n• Child meals\n• Bassinets\n• Extra baby food warming\n• Adjacent seats",
                'sort_order' => 133,
            ],

            // =============================================
            // TRAVELING TOGETHER - TRAVELING WITH PETS
            // =============================================
            [
                'category' => 'traveling-together',
                'question' => 'How do I travel with my pet?',
                'answer' => "<strong>Traveling with Pets Guide:</strong>\n\n<strong>In-Cabin (Small Pets):</strong>\n• Dogs and cats mostly\n• Must fit in carrier under seat\n• Carrier max: ~18\" x 11\" x 11\"\n• Pet + carrier under 20 lbs usually\n• Fee: \$95-200 each way\n• Limited spots - book early!\n\n<strong>Checked Pets (Cargo):</strong>\n• For larger pets\n• IATA-approved hard kennel required\n• Climate-controlled cargo hold\n• Fee: \$200-500+\n• Temperature restrictions apply\n• Not available on all routes\n\n<strong>Pet Shipping Services:</strong>\n• Door-to-door pet transport\n• Professional handlers\n• Best for complex itineraries\n• Expensive but comprehensive\n\n<strong>Preparation:</strong>\n• Vet visit 10 days before\n• Health certificate required\n• Update microchip info\n• Practice with carrier\n• Don't feed 4-6 hours before\n• Walk before check-in\n\n<strong>Restricted Breeds:</strong>\n• Snub-nosed breeds (pugs, bulldogs) often restricted\n• Check airline pet policy carefully",
                'sort_order' => 134,
            ],
            [
                'category' => 'traveling-together',
                'question' => 'What documents do I need to fly with a pet?',
                'answer' => "<strong>Pet Travel Documentation:</strong>\n\n<strong>Domestic Flights (US):</strong>\n• Health certificate from vet (within 10 days)\n• Proof of rabies vaccination\n• Some states have additional requirements\n\n<strong>International Flights:</strong>\n• USDA-endorsed health certificate\n• Rabies titer test (some countries)\n• Import permit (destination country)\n• Microchip (ISO standard)\n• Specific vaccinations per destination\n• Quarantine info (UK, Australia, etc.)\n\n<strong>Service Animals:</strong>\n• DOT Service Animal form\n• Vet health documentation\n• Attestation of behavior\n• Submit 48 hours before flight\n\n<strong>Getting Documents:</strong>\n1. Visit your vet 10 days before\n2. Get health certificate signed\n3. For international: Get USDA endorsement\n4. Check destination country requirements\n5. Make copies of everything\n\n<strong>Plan Ahead:</strong>\nSome requirements take weeks. Start 2-3 months early for international!",
                'sort_order' => 135,
            ],
            [
                'category' => 'traveling-together',
                'question' => 'What are the rules for service animals on flights?',
                'answer' => "<strong>Service Animals on Flights:</strong>\n\n<strong>Definition (US DOT):</strong>\n• Dogs only (as of 2021)\n• Individually trained to perform tasks\n• For person with disability\n• Emotional support animals are NOT service animals\n\n<strong>What's Required:</strong>\n• DOT Service Animal Air Transportation Form\n• DOT Service Animal Relief Attestation Form\n• Submit 48 hours before departure\n• Health/behavior attestation from owner\n\n<strong>Your Rights:</strong>\n• No fee charged\n• Can fly in cabin\n• Must be on floor or in lap\n• Cannot block aisles\n• One service animal per person typically\n\n<strong>Airline May Deny If:</strong>\n• Animal poses safety threat\n• Documentation incomplete\n• Animal is disruptive\n• Too large to be accommodated\n\n<strong>Emotional Support Animals (ESA):</strong>\n• No longer recognized by US airlines\n• Must follow pet policies\n• Fees apply\n• Cabin restrictions apply\n\n<strong>Psychiatric Service Dogs:</strong>\n• Still considered service animals\n• Same rights as other service dogs\n• Must perform trained task",
                'sort_order' => 136,
            ],

            // Pet Travel Checklist
            [
                'category' => 'traveling-together',
                'question' => 'What should I pack for traveling with my pet?',
                'answer' => "<strong>Pet Travel Checklist</strong>\n\nTraveling with your pet is a breeze when you're well-prepared! Here's everything you need for a purr-fect trip:\n\n<strong>&check; Vaccinations/Documentation</strong>\n• Current vaccination records\n• Health certificate (if required)\n• Visit <a href=\"https://www.aphis.usda.gov/pet-travel\" target=\"_blank\">aphis.usda.gov</a> for international pet travel requirements\n\n<strong>&check; ID Tags</strong>\n• Up-to-date contact info on collar\n• Microchip information\n\n<strong>&check; Pet License</strong>\n• Current registration\n• Rabies tag\n\n<strong>&check; FAA-Approved Carrier</strong>\n• Max dimensions: 17\" L x 12.5\" W x 8.5\" H (may vary by airline)\n• Must fit under seat in front of you\n• Well-ventilated and secure\n\n<strong>&check; Pet Treats</strong>\n• Favorite snacks for comfort\n• Avoid feeding heavy meals before flight\n\n<strong>&check; Favorite Toy</strong>\n• Familiar comfort item\n• Nothing with squeakers (courtesy to other passengers)\n\n<strong>&check; Supplies</strong>\n• Collapsible water bowl\n• Waste bags\n• Absorbent pads for carrier\n• Leash for airport transfers\n\n<strong>&check; Pre-Flight Workout</strong>\n• Exercise your pet before heading to airport\n• A tired pet is a calm traveler!",
                'sort_order' => 137,
            ],

            // =============================================
            // PROHIBITED ITEMS - CHECKED BAGS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What items are prohibited in checked bags?',
                'answer' => "<strong>Items Prohibited in Checked Bags</strong>\n\nThe following hazardous materials or dangerous goods are NOT allowed in checked bags:\n\n<strong>Electronics & Batteries:</strong>\n• Balance gliders, hoverboards, electric skateboards with lithium batteries\n• Spillable batteries (except wheelchairs)\n• E-cigarettes/smokeless cigarettes (must carry in cabin)\n• Smart Bags with installed lithium batteries (unless battery removed)\n• Samsung Galaxy Note 7 (per FAA guidance)\n• Speakers/amplifiers over 10 inches\n• Spare lithium batteries (carry-on only, max 2 per customer, under 160Wh)\n\n<strong>Compressed Gases & Fuels:</strong>\n• Compressed gas cylinders (fire extinguishers, A/C units, etc.)\n• CO2 cartridges\n• Gasoline and liquid fuels\n• Hydrocarbon gas refills\n• Gas torches\n• Oxygen tanks\n• Scuba tanks (full or empty)\n• Used camping stoves\n\n<strong>Chemicals & Hazardous Materials:</strong>\n• Chlorine for pools/spas\n• Liquid bleach\n• Spray paint\n• Oil-based paint (latex/water-based also prohibited per JetBlue policy)\n• Turpentine and paint thinner\n• Pesticides and poisons\n• Radioactive materials\n• Magnetized materials\n• Chemicals\n\n<strong>Explosives & Fire Hazards:</strong>\n• Explosives and fireworks\n• Flares\n• Matches (any kind)\n• Dry ice beyond 5.5 lbs/2.5 kg\n\n<strong>Other Prohibited Items:</strong>\n• Mace/pepper spray (per JetBlue policy)\n• Tear gas\n• Firearms (prohibited for UK, EU, Jamaica travel)\n• Motorized tools (chainsaws, generators - even brand new)\n• Television sets\n\n<strong>Can't find your item?</strong> Visit the <a href=\"https://www.faa.gov/hazmat/packsafe\" target=\"_blank\">FAA's website</a> for a complete list. Not sure? <a href=\"https://www.tsa.gov/travel/security-screening/whatcanibring/all\" target=\"_blank\">Check with TSA</a>.",
                'sort_order' => 138,
            ],

            // =============================================
            // PROHIBITED ITEMS - CHECKED BAGS (UK AIRPORTS)
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What items are prohibited in checked bags at UK airports (LHR & LGW)?',
                'answer' => "<strong>Items Prohibited in Hold Baggage at London Heathrow & Gatwick</strong>\n\nPassengers are not permitted to carry the following in hold baggage:\n\n<strong>Explosives and Incendiary Substances:</strong>\n• Ammunition\n• Blasting caps\n• Detonators and fuses\n• Mines, grenades, and other explosive military stores\n• Fireworks and other pyrotechnics\n• Smoke-generating canisters and cartridges\n• Dynamite, gunpowder, and plastic explosives\n\nThese items are capable of being used to cause serious injury or pose a threat to aircraft safety.",
                'sort_order' => 139,
            ],

            // =============================================
            // PROHIBITED ITEMS - CARRY-ON (DUAL-USE ITEMS)
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What dual-use items are prohibited in carry-on bags?',
                'answer' => "<strong>Dual-Use Items Prohibited in Carry-On Bags</strong>\n\nProhibited items include weapons, explosives, incendiaries, and items that are seemingly harmless but may be used as weapons. Bringing a prohibited item to a security checkpoint - even accidentally - is illegal.\n\n<strong>Sharp Objects:</strong>\n• Any device with folding or retractable blade\n• Box cutters and razor blades\n• Knives (any length, composition, or description)\n• Meat cleavers\n• Metal scissors with pointed tips\n• Ice axes/ice picks\n• Sabers and swords\n• Spare blades\n• Straight razors\n\n<strong>Sports Gear:</strong>\n• Balance gliders, hoverboards with lithium batteries\n• Baseball bats and cricket bats\n• Bows and arrows\n• Camping stoves\n• Golf clubs\n• Hockey sticks and lacrosse sticks\n• Pool cues\n• Self-inflating life vests\n• Ski poles\n• Spear guns\n\n<strong>Tools:</strong>\n• Axes and hatchets\n• Cattle prods\n• Crowbars\n• Drills (including cordless portable power drills)\n• Hammers\n• Motorized tools (chainsaws, generators)\n• Saws (including cordless portable power saws)\n• Screwdrivers (except eyeglass repair kits)\n• Tools greater than 7 inches\n• Wrenches and pliers\n\n<strong>Martial Arts/Self Defense Items:</strong>\n• Billy clubs, blackjacks, night sticks\n• Brass knuckles\n• Dog-repellent spray\n• Kubatons\n• Mace/pepper spray\n• Martial arts weapons\n• Nunchakus\n• Stun guns/shocking devices\n• Throwing stars\n\n<strong>Guns and Firearms:</strong>\nView airline firearm policy for info on firearms, shooting equipment, airsoft, BB guns, air guns, pellet guns, and realistic replicas.\n\nNot sure? <a href=\"https://www.tsa.gov/travel/security-screening/whatcanibring/all\" target=\"_blank\">Check with TSA</a>.",
                'sort_order' => 140,
            ],

            // =============================================
            // PROHIBITED ITEMS - CARRY-ON (EXPLOSIVES & FLAMMABLES)
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What explosive and flammable items are prohibited in carry-on?',
                'answer' => "<strong>Explosives and Flammables Prohibited in Carry-On</strong>\n\n<strong>Explosive Materials:</strong>\n• Blasting caps\n• Dynamite\n• Fireworks\n• Flares (in any form)\n• Hand grenades\n• Plastic explosives\n• Realistic replicas of explosives\n\n<strong>Flammable Items:</strong>\n• Aerosol (except personal care/toiletries in limited quantities)\n• Fuels and gasoline\n• Gas torches\n• Lighter fluid\n• Matches (strike-anywhere prohibited; 1 book safety matches allowed)\n• MREs (self-heating Meals Ready to Eat)\n• Realistic replicas of incendiaries\n• Torch lighters\n• Turpentine and paint thinner\n\n<strong>Chemicals:</strong>\n• Chlorine for pools and spas\n• Compressed gas cylinders (including fire extinguishers)\n• Helium-filled balloons\n• Liquid bleach\n• Paint\n• Spillable batteries\n• Tear gas\n\n<strong>Personal Air Purifiers:</strong>\n• Small portable air cleaners worn with neck strap\n• NOT considered \"medical devices\"\n• May NOT be used onboard at any time\n• Must be in \"OFF\" position\n• Battery-operated models prohibited from checked bags",
                'sort_order' => 141,
            ],

            // =============================================
            // PROHIBITED ITEMS - CARRY-ON (UK AIRPORTS)
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What items are prohibited in carry-on at UK airports (LHR & LGW)?',
                'answer' => "<strong>Items Prohibited in Carry-On at London Heathrow & Gatwick</strong>\n\n<strong>a. Guns, Firearms and Projectile Devices:</strong>\n• Firearms (pistols, revolvers, rifles, shotguns)\n• Toy guns, replicas, imitation firearms\n• Component parts of firearms (excluding telescopic sights)\n• Compressed air and CO2 guns\n• Signal flare pistols and starter pistols\n• Bows, cross bows and arrows\n• Harpoon guns and spear guns\n• Slingshots and catapults\n\n<strong>b. Stunning Devices:</strong>\n• Stun guns, Tasers, stun batons\n• Animal stunners and killers\n• Mace, pepper sprays, capsicum sprays\n• Tear gas, acid sprays, animal repellent sprays\n\n<strong>c. Sharp Point or Edge Objects:</strong>\n• Axes, hatchets, cleavers\n• Ice axes and ice picks\n• Razor blades and box cutters\n• Knives with blades over 6cm\n• Scissors with blades over 6cm (from fulcrum)\n• Martial arts equipment with sharp point/edge\n• Swords and sabres\n\n<strong>d. Workmen's Tools:</strong>\n• Crowbars\n• Drills and drill bits (including cordless)\n• Tools with blade/shaft over 6cm (screwdrivers, chisels)\n• Saws (including cordless)\n• Blowtorches\n• Bolt guns and nail guns\n\n<strong>e. Blunt Instruments:</strong>\n• Baseball and softball bats\n• Clubs and batons (billy clubs, blackjacks, night sticks)\n• Martial arts equipment\n\n<strong>f. Explosives and Incendiaries:</strong>\n• Ammunition, blasting caps, detonators\n• Replica or imitation explosive devices\n• Mines, grenades, military stores\n• Fireworks and pyrotechnics\n• Smoke-generating canisters\n• Dynamite, gunpowder, plastic explosives",
                'sort_order' => 142,
            ],

            // =============================================
            // 3-1-1 LIQUIDS DIRECTIVE
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What is the 3-1-1 liquids rule for carry-on bags?',
                'answer' => "<strong>3-1-1 Directive for Carry-On Bags</strong>\n\n<strong>The 3-1-1 Rule:</strong>\n• <strong>3.4 oz/100 ml</strong> - bottle or less per container\n• <strong>1 quart-sized</strong> - clear, plastic, zip-top bag\n• <strong>1 bag</strong> - per passenger placed in screening bin\n\n<strong>What This Includes:</strong>\n• Beverages\n• Shampoo and conditioner\n• Suntan lotion\n• Creams and toothpaste\n• Hair gel and hair spray\n• Other items of similar consistency\n\n<strong>Items That Don't Fit Must Be Checked!</strong>\n\n<strong>Liquid Exemptions (Declare at Checkpoint):</strong>\n• Medications (liquid, gel, and aerosol)\n• Liquids/gels for diabetic or medical needs\n• Mastectomy products, prosthetic items with gels/saline\n• Gels or frozen liquids for medical cooling needs\n\n<strong>Traveling with Formula, Breast Milk, or Juice:</strong>\n• Greater than 3.4 oz allowed in reasonable quantities\n• Separate from your 3-1-1 bag\n• Declare at checkpoint\n• Present for additional inspection\n• You will NOT be asked to test or taste\n\n<strong>Duty-Free Items:</strong>\n• Liquids purchased inside sterile area are permitted onboard\n• International flights may have limitations based on final destination\n\n<strong>Questions?</strong> Contact <a href=\"https://www.tsa.gov/contact-center/form/security-issue\" target=\"_blank\">TSA directly</a>.",
                'sort_order' => 143,
            ],

            // =============================================
            // PERMITTED ITEMS - PERSONAL CARRY-ON
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What personal items are permitted in carry-on bags?',
                'answer' => "<strong>Personal Items Permitted in Carry-On Bags</strong>\n\n<strong>Grooming Items:</strong>\n• Corkscrews\n• Curling irons (butane accepted if cannot be removed)\n• Cuticle cutters\n• Eyelash curlers\n• Hair curlers (hydrocarbon gas - 1 set with safety cover; refills not permitted)\n• Nail clippers and nail files\n• Safety razors (including disposables)\n• Tweezers\n\n<strong>Tools & Scissors:</strong>\n• Scissors (plastic or metal with blunt tips)\n• Eyeglass repair tools (including screwdrivers)\n• Tools 7 inches or less (wrenches, pliers, screwdrivers)\n\n<strong>Other Permitted Items:</strong>\n• Dry ice (max 5.5 lbs/2.5 kg)\n• Electronic cigarettes (device OFF, disconnected from charger)\n• Knives (round-bladed butter or plastic only)\n• Needles (knitting, crochet, needlepoint)\n• Safety matches (1 book)\n• Toiletries with aerosols in limited quantities\n• Toy weapons\n• Transformer robots\n• Umbrellas\n• Walking canes",
                'sort_order' => 144,
            ],

            // =============================================
            // PERMITTED ITEMS - ELECTRONICS
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What electronic devices are permitted in carry-on bags?',
                'answer' => "<strong>Electronic Devices Permitted in Carry-On</strong>\n\n<strong>Allowed Devices:</strong>\n• Camcorders\n• Cameras and equipment (undeveloped film recommended in carry-on)\n• Laptop computers\n• Pagers\n• Portable electronic devices (phones, tablets - set to airplane mode)\n• Portable video game devices\n• Speakers/amplifiers (under 10 inches; larger may need approval)\n\n<strong>Smart Bags:</strong>\n• Bags with integrated lithium batteries/power banks allowed in carry-on\n• NOT permitted in checked bags unless battery is removed\n\n<strong>Spare Lithium Batteries:</strong>\n• NOT permitted in checked bags\n• ALLOWED in carry-on if:\n  - Terminals are insulated in protective case or plastic bag\n  - Maximum 2 spare batteries per customer\n  - Battery does not exceed 160 watt hours\n\n<strong>All Batteries for Devices:</strong>\nDue to fire risk, all batteries must be:\n• Packed in original retail package, OR\n• Wrapped in insulating tape to prevent contact with metal objects\n\n<strong>Important:</strong> Lithium batteries should be in carry-on (not checked) to protect from crushing/puncture.\n\n<strong>Lithium Batteries in Devices:</strong>\n• Consumer electronics (watches, cameras, phones, laptops, etc.) containing lithium batteries are accepted in carry-on\n• Checked devices must be turned OFF and prevented from accidental activation\n• If carry-on is gate-checked, remove all spare lithium batteries\n\nSee <a href=\"https://www.faa.gov/hazmat/packsafe\" target=\"_blank\">FAA PackSafe</a> for complete battery guidelines.",
                'sort_order' => 145,
            ],

            // =============================================
            // PERMITTED ITEMS - MEDICATION
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What medications are permitted in carry-on bags?',
                'answer' => "<strong>Medication Permitted in Carry-On</strong>\n\nWe know how important your medication is to you.\n\n<strong>What's Allowed:</strong>\n• Liquid, gel, and aerosol medications\n• Prescription medications in any quantity\n• Over-the-counter medications\n• Medical necessity items\n\n<strong>Exemptions from 3-1-1 Rule:</strong>\n• Medications can exceed 3.4 oz/100 ml\n• Must declare at security checkpoint\n• May be subject to additional screening\n\n<strong>Recommendations:</strong>\n• Keep medications in original containers\n• Bring doctor's letter for controlled substances\n• Carry enough for your trip plus extra\n• Keep in carry-on (not checked bag)\n• Bring prescription copies for international travel\n\n<strong>Diabetic Supplies:</strong>\n• Insulin and supplies allowed\n• Notify screener you have diabetes supplies\n• Syringes permitted with insulin\n• Continuous glucose monitors allowed\n\n<strong>Travel Health Kit Essentials:</strong>\n• Prescription medications\n• Pain relievers\n• Antihistamines\n• Motion sickness medication\n• Basic first aid supplies",
                'sort_order' => 146,
            ],

            // =============================================
            // ASSISTIVE DEVICES
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What assistive devices can I bring on the plane?',
                'answer' => "<strong>Assistive and Special Devices</strong>\n\nThere's NO LIMIT to the number of assistive devices you can bring as carry-on or checked item. They do NOT count against your bag allowance.\n\n<strong>Assistive Devices Include:</strong>\n• Car seats\n• Crutches and canes\n• Child carriers/backpack carriers\n• Walkers\n• Braces/prosthesis\n• Wheelchairs\n• Wheelchair batteries\n• Strollers (pet strollers NOT included)\n• Breast pumps\n• POC and CPAP machines\n• Crates for Service/Emotional Support Animals\n\n<strong>Size Requirements:</strong>\n• Must fit in overhead bins to be brought onboard\n• If too large, can be gate-checked\n• Gate-checked items returned to jetbridge first\n• Or pick up at baggage claim\n\n<strong>Battery-Powered Devices:</strong>\n• Respirators, CPAP machines, POCs, ventilators accepted\n• Allowed in checked bags AND cabin\n• Non-spillable batteries required\n• Must be marked \"NONSPILLABLE\" or \"NON-SPILLABLE BATTERY\"\n• OR completely enclosed in a case\n\n<strong>FAA Guidance:</strong>\nThe <a href=\"https://www.faa.gov/hazmat/packsafe\" target=\"_blank\">FAA provides guidance</a> for safely bringing your assistive devices.\n\n<strong>Note:</strong> If battery is not labeled \"non-spillable\" or enclosed in case, it will be treated as spillable battery with additional procedures required.",
                'sort_order' => 147,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - KNOW BEFORE YOU GO
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What do I need to know before international travel?',
                'answer' => "<strong>International Travel: Know Before You Go</strong>\n\nCustomers are responsible for meeting ALL travel and entry requirements for their destination and any intermediate points.\n\n<strong>Your Responsibilities:</strong>\n• Valid passport\n• Required visas\n• Valid U.S. resident card (to fly back to the U.S.)\n• Required health protocols\n• Contact tracing requirements\n\n<strong>Important Timelines:</strong>\n• <strong>Check-in (with bags):</strong> 3 hours prior to departure recommended\n• <strong>Flight closes:</strong> 60 minutes prior to departure - NO EXCEPTIONS\n• <strong>Check-in method:</strong> Online or at airport check-in counters\n\n<strong>Before You Travel:</strong>\n1. Verify passport validity (6+ months)\n2. Research visa requirements for destination\n3. Check health requirements (vaccinations, testing)\n4. Confirm you have onward/return travel proof\n5. Download required apps or forms\n\n<strong>Pro Tip:</strong> Use our online travel documentation tool to check specific requirements for your destination.",
                'sort_order' => 148,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - PASSPORTS
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What are the passport requirements for international travel?',
                'answer' => "<strong>Passport Requirements</strong>\n\nA valid passport is required for ALL customers (regardless of age) traveling to or from the United States.\n\n<strong>Important:</strong> A U.S. passport <strong>card</strong> CANNOT be used for airline travel.\n\n<strong>Passport Condition:</strong>\n• Must be in good condition (not damaged, torn, or defaced)\n• Per U.S. Department of State requirements\n\n<strong>Validity Requirements:</strong>\n• Some countries require passports valid for at least <strong>6 months</strong> from entry date\n• Some countries require <strong>2-4 blank pages</strong> available\n• Check destination country requirements before travel\n\n<strong>Name Matching:</strong>\n• Name on passport MUST match name on reservation\n• If names don't match, you may need additional documents\n• Example: Notarized marriage certificate for name change\n\n<strong>Manage Your Passport:</strong>\nFor information on how to obtain, renew, or manage your passport, visit the <a href=\"https://travel.state.gov/content/travel/en/passports.html\" target=\"_blank\">U.S. Department of State Passport website</a>.",
                'sort_order' => 149,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - OTHER DOCUMENTS
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What other travel documents might I need besides a passport?',
                'answer' => "<strong>Other Travel Documents You May Need</strong>\n\nIn addition to your passport, some destinations require further documentation:\n\n<strong>Common Requirements:</strong>\n• <strong>Valid visa</strong> - check embassy requirements\n• <strong>Tourist card</strong> - some destinations require purchase on arrival\n• <strong>Proof of health insurance</strong> and/or immunizations\n• <strong>Proof of onward or return travel</strong> (if not a national of destination country)\n\n<strong>Traveling with Children:</strong>\n• <strong>Minor travel consent form</strong> required if:\n  - Child traveling internationally with only one parent\n  - Child traveling with another adult (not parent)\n• Download Minor Travel Consent Form before travel\n\n<strong>Find Requirements:</strong>\nVisit the <a href=\"https://travel.state.gov/content/travel/en/international-travel.html\" target=\"_blank\">U.S. Department of State International Travel Information website</a> for:\n• Country-specific requirements\n• Embassy information\n• Travel advisories",
                'sort_order' => 150,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - UK ETA REQUIREMENTS
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What are the UK entry requirements (ETA)?',
                'answer' => "<strong>United Kingdom Entry Requirements</strong>\n\n<strong>NEW UK ETA REQUIREMENT:</strong>\nAll travelers (including children) from the U.S., Canada, and other visa-free countries must have an <strong>Electronic Travel Authorisation (ETA)</strong> to enter or travel through the UK.\n\n<strong>How to Apply:</strong>\n• Fastest way: Download the <strong>UK ETA app</strong>\n• Processing time: Up to <strong>3 business days</strong>\n• Apply before travel - don't wait until departure day!\n\n<strong>Who Needs ETA:</strong>\n• U.S. citizens\n• Canadian citizens\n• Citizens of other visa-free countries\n• All ages including children\n\n<strong>What ETA Covers:</strong>\n• Entry to the UK\n• Transit through the UK\n• Valid for tourism, business, transit\n\n<strong>Important:</strong> Do not travel without confirmed ETA approval. Check the <a href=\"https://www.gov.uk/guidance/apply-for-an-electronic-travel-authorisation-eta\" target=\"_blank\">UK Government ETA page</a> for current information and application.",
                'sort_order' => 151,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - US TERRITORIES
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What documents do I need for Puerto Rico, St. Thomas, and St. Croix?',
                'answer' => "<strong>Documentation for U.S. Territories</strong>\n\n<strong>Puerto Rico, St. Thomas, and St. Croix:</strong>\n\n<strong>For U.S. Citizens:</strong>\n• Passport NOT required to enter U.S. territories\n• <strong>Recommended:</strong> Carry proof of U.S. residency or citizenship for return to the United States\n\n<strong>For Non-U.S. Citizens:</strong>\n• Valid passport REQUIRED for travel between U.S. and any U.S. territory\n• Applicable visa requirements still apply\n\n<strong>Be Prepared:</strong>\n• Random document and bag inspections may occur in any U.S. territory\n• All customers should have identification ready\n\n<strong>More Information:</strong>\nFind detailed travel document requirements at the <a href=\"https://travel.state.gov\" target=\"_blank\">U.S. Department of State website</a>.",
                'sort_order' => 152,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - ESTA PROGRAM
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What is the ESTA program for non-U.S. citizens?',
                'answer' => "<strong>ESTA Program for Non-U.S. Citizens</strong>\n\nSome customers may be eligible for a <strong>visa waiver</strong> under the Customs and Border Protection's ESTA program.\n\n<strong>What is ESTA?</strong>\n• Electronic System for Travel Authorization\n• Allows visa-free travel to the U.S. for eligible countries\n• Part of the Visa Waiver Program (VWP)\n\n<strong>Who Can Apply:</strong>\n• Citizens of VWP countries (40 countries including UK, Germany, Japan, Australia, etc.)\n• Traveling to U.S. for tourism or business\n• Staying 90 days or less\n\n<strong>ESTA Details:</strong>\n• Valid for 2 years or until passport expires\n• Allows multiple entries to the U.S.\n• Must be approved BEFORE travel\n• Cost: \$21 USD\n\n<strong>Apply Early:</strong>\nTravelers are encouraged to apply when preparing travel plans - don't wait until the last minute!\n\n<strong>Apply Now:</strong>\nFor more information and to apply, visit the <a href=\"https://esta.cbp.dhs.gov\" target=\"_blank\">CBP ESTA website</a>.",
                'sort_order' => 153,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - BIOMETRIC BOARDING
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What is biometric self-boarding?',
                'answer' => "<strong>Biometric Self-Boarding: The Future is Here</strong>\n\nWe're piloting a <strong>paperless and deviceless</strong> biometric self-boarding process on select international flights.\n\n<strong>What is Biometric Boarding?</strong>\n• Uses facial recognition technology\n• No need for boarding pass or ID\n• Secure verification via Customs & Border Protection's Traveler Verification Service (TVS)\n\n<strong>Currently Available At:</strong>\n• New York (JFK)\n• Boston (BOS)\n• Washington, DC (DCA)\n• Fort Lauderdale (FLL)\n\n<strong>How It Works:</strong>\n1. Approach the biometric camera at the gate\n2. Your face is matched to your passport photo on file\n3. Verification takes seconds\n4. Board the aircraft - no documents needed!\n\n<strong>Benefits:</strong>\n• Faster boarding process\n• No fumbling for documents\n• Enhanced security\n• Seamless travel experience\n\n<strong>Note:</strong> Biometric boarding is optional. You can always choose traditional document verification.",
                'sort_order' => 154,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - CONNECTING FLIGHTS
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What do I need for connecting international flights through the U.S.?',
                'answer' => "<strong>Connecting International Flights in the U.S.</strong>\n\n<strong>Requirements for International Travelers:</strong>\n• Valid passport for U.S. entry\n• Valid visa for the U.S. (unless ESTA/VWP eligible)\n• May need visa for final destination country\n\n<strong>Baggage at Connection:</strong>\n• You may need to <strong>claim your checked bags</strong> upon arriving in the U.S.\n• Clear Customs and Immigration with bags\n• <strong>Recheck bags</strong> to your final destination\n• Allow extra time for this process\n\n<strong>Before Departure:</strong>\n• Verify at the ticket counter whether bags will be checked through to final destination\n• Know your connection time requirements\n• Factor in Customs/Immigration processing time\n\n<strong>Tips:</strong>\n• Book connections with 2-3 hours minimum\n• Know where to recheck bags at connecting airport\n• Have all documents ready for each entry point",
                'sort_order' => 155,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - CHECK-IN TIMES
            // =============================================
            [
                'category' => 'requirements',
                'question' => 'What are the check-in times for international flights?',
                'answer' => "<strong>International Flight Check-In Times</strong>\n\n<strong>Recommended Arrival Time:</strong>\n• <strong>3 hours before</strong> scheduled departure\n• Especially important if checking bags\n\n<strong>CRITICAL - Flight Closes:</strong>\n• <strong>60 minutes</strong> prior to scheduled departure\n• <strong>NO EXCEPTIONS</strong>\n• Must clear immigration and security at least 1 hour before departure\n\n<strong>Allow Time For:</strong>\n• Getting to the correct terminal\n• Check-in for your flight\n• Immigration processing\n• Security screening\n• Walking to your gate\n\n<strong>U.S. Pre-Clearance Airports:</strong>\nIf traveling from these airports, check Customs closing times at <a href=\"https://www.cbp.gov\" target=\"_blank\">US Customs & Border Protection website</a>:\n• Aruba (AUA)\n• Bermuda (BDA)\n• Dublin (DUB)\n• Nassau (NAS)\n• Vancouver (YVR)\n\n<strong>Important:</strong> You must check in during Customs hours of operation (regardless of flight departure times or delays) or you will be <strong>denied boarding</strong>.",
                'sort_order' => 156,
            ],

            // =============================================
            // INTERNATIONAL TRAVEL - BAG POLICIES
            // =============================================
            [
                'category' => 'bags',
                'question' => 'What are the bag policies for international flights?',
                'answer' => "<strong>International Flight Bag Policies</strong>\n\n<strong>Included with All Fares:</strong>\n• Carry-on bag (space permitting) that fits in overhead bin\n• Personal item (purse, daypack, laptop bag, or approved pet carrier) that fits under seat\n\n<strong>Important Restrictions:</strong>\n• <strong>Boxes NOT accepted</strong> as checked bags on international flights\n• Non-hazardous items may be packed in checked bags\n• NOT liable for damage to fragile items (TVs, electronics, etc.)\n\n<strong>Inspection Notice:</strong>\n• Bags may be inspected by Customs or TSA at any time\n• If selected, you will be required to repack and close bags\n\n<strong>Connecting Flights:</strong>\n• You may need to collect bags after clearing Customs\n• Recheck bags for continuing flights\n• Verify at ticket counter before departure if bags check through to final destination\n\n<strong>Humanitarian Organizations:</strong>\nOrganizations transporting supplies are subject to the same bag allowances and guidelines as all other customers.\n\n<strong>Tip:</strong> Pack valuables and essentials in your carry-on in case checked bags are delayed.",
                'sort_order' => 157,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                [
                    'question' => $faq['question'],
                ],
                $faq
            );
        }

        $this->command->info('Travel Info FAQs seeded successfully!');
    }
}

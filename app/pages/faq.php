<?php
$page = 'faq';
$path = '/faq';
$title = 'FAQ | Ibes Car Rental Antigua';
$description = 'Find answers to common questions on licenses, insurance, payments, fuel policy, child seats, and driving in Antigua.';
$styles = ['faq'];

// [question, answer]. Also sent to search engines as FAQPage structured data (app/partials/header.php).
$faqs = [
    ['Is insurance included in my rental agreement?',
        'For the insurance policy, it is optional but we do recommend that you rent with the additional insurance because if you do not rent with the insurance and you damage the vehicle you are responsible to cover all damages for the vehicle. Whereas if you rent with the insurance and any damage occur you are only allowed to pay $1500 and the insurance will cover the rest.'],
    ['What is required when I rent a car?',
        'A valid Driver\'s License and Antigua & Barbuda Temporary License which is valid for 3 months at a cost of USD$20.00.'],
    ['Will there be a fee if I have to cancel my reservation?',
        'No, provided that Ibes Car Rental has not dispatched a vehicle at the time you cancel.'],
    ['When does the rental time start and stop?',
        'The start time of the rental period shall be at the actual delivery and acceptance by the individual of the vehicle. The ending time shall be at the end of rental time period. Ibes Car Rental will make prior arrangements for pick ups and drop offs at locations most convenient for you.'],
    ['What is the rental time period?',
        'Daily Rentals: Daily rentals are based on a 24-hour period. Weekly Rentals: Weekly rentals are based on a week to week period and the same for Monthly rentals. Long Term/Leasing: Terms will be arranged. If the car is returned after the 24-hour period, then an additional charge is assessed.'],
    ['Which side of the road do you drive on in Antigua? Can I drive my rental vehicle off road?',
        'In Antigua & Barbuda, we drive on the left side of the road. Our rental vehicles should stay on main roads vs off-roads as they are not off-road vehicles.'],
    ['What methods of payment do you accept?',
        'We accept cash, and major Credit Cards - Visa & MasterCard.'],
    ['What exchange rate do you use from $USD to $ECD?',
        'The local currency in Antigua is Eastern Caribbean Dollars (ECD). The fixed bank rate for conversion of USD to ECD is US$1.00 = EC$2.7169. We accept payment in both USD and ECD.'],
    ['Will my rental payment cover for damages?',
        'Only if accident collision insurance is taken at an additional daily rate indicated in your rental agreement. This is optional.'],
    ['Can anyone else drive my rental vehicle?',
        'Yes. Additional driver(s) can be added to rental agreement.'],
    ['Do you provide child safety seats?',
        'Yes. This option is a complimentary offer (upon availability) and is recommended by Law for children under the age of four.'],
    ['How do I navigate around the Island?',
        'A complementary offer (upon availability) is given for GPS turn-by-turn navigation. Also, maps are available in your vehicle.'],
    ['How should I return my vehicle?',
        'All vehicles should be returned in the same condition as when the rental vehicle were delivered or picked up. If the vehicle is not fueled, you will be charged a fuel charge.'],
    ['What is the total cost of renting a car?',
        'The total includes the base rental fee plus insurance, taxes, and any extras. Request a cost breakdown to avoid surprises.'],
    ['What is the fuel policy?',
        'Most agreements require you to return the car with a full tank. Returning it with less may incur refueling charges.'],
    ['What should I do if I have an accident or mechanical issue?',
        'Contact emergency services if needed, then call Ibes Car Rental using the number in your agreement for assistance.'],
    ['What happens if I return the car late?',
        'Late returns may incur extra charges. Contact Ibes Car Rental ahead of time if you\'re running late.'],
    ['Can I rent without a reservation?',
        'Yes, but it\'s recommended to book in advance, especially during peak seasons.'],
];
include __DIR__ . '/../partials/header.php';
?>
<section class="general-header">
    <h1>Frequently Asked Questions</h1>
</section>

<section id="faq-section">
    <div class="inner">
        <div id="faq-header">
            <span>Select a question to see the answer</span>
            <div></div>
        </div>

        <div id="faqs">
<?php foreach ($faqs as [$question, $answer]) { ?>
            <div class="faq ">
                <button type="button" class="faq-top">
                    <div class="faq-toggle"></div>
                    <span class="faq-question"><?= e($question) ?></span>
                </button>
                <div class="faq-answer-wrap ">
                    <p class="faq-answer"><?= e($answer) ?></p>
                </div>
            </div>
<?php } ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>

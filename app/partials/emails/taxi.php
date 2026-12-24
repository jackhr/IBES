<?php
/**
 * Taxi request email to the office (the same layout as the old site's).
 * @var string $site @var int $requestId @var string $name @var string $email @var string $phone @var string $pickUp
 * @var string $dropOff @var string $when @var int $passengers @var string $message
 */
$font = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
$th = 'text-align:left;background:#f5f5f5';
$link = 'color:#586771;text-decoration:underline';
$rows = [
    ['Customer Name', e($name)],
    ['Email', '<a href="mailto:' . e($email) . '" style="' . $link . '">' . e($email) . '</a>'],
    ['Phone', '<a href="tel:' . e($phone) . '" style="' . $link . '">' . e($phone) . '</a>'],
    ['Pick Up Location', e($pickUp)],
    ['Drop Off Location', e($dropOff)],
    ['Pick Up Time', e($when)],
    ['Passengers', e($passengers)],
    ['Special Requirements', trim($message) === '' ? '<i>None</i>' : nl2br(e($message))],
];
?>
<div style="background-color:#f7f7f7;margin:0;padding:70px 0;width:100%">
    <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color:#ffffff;border:1px solid #dedede;border-radius:3px;margin:auto;">
        <tbody>
            <tr>
                <td align="center" valign="top">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#586771;color:#ffffff;border-bottom:0;font-weight:bold;line-height:100%;vertical-align:middle;<?= $font ?>border-radius:3px 3px 0 0">
                        <tbody>
                            <tr>
                                <td style="padding:32px 40px;display:block">
                                    <h1 style="<?= $font ?>font-size:28px;font-weight:300;line-height:150%;margin:0;text-align:center;color:#ffffff;background-color:inherit">New Taxi Reservation Request</h1>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td valign="top" style="padding:40px">
                    <div style="color:#636363;<?= $font ?>font-size:14px;line-height:150%;text-align:left">
                        <p style="margin:0 0 16px">Hi <?= e($site) ?> team,</p>
                        <p style="margin:0 0 16px">A new taxi request has been submitted on the website.</p>
                        <p style="margin:0 0 16px">Review the details below and follow up with the customer.</p>
                        <h2 style="color:#586771;display:block;<?= $font ?>font-size:18px;font-weight:bold;line-height:130%;margin:0 0 18px;text-align:left">Taxi Request #<?= e($requestId) ?></h2>
                        <table cellspacing="0" cellpadding="10" border="1" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;width:100%;border-collapse:collapse;<?= $font ?>">
                            <tbody>
<?php foreach ($rows as $i => [$label, $value]) { ?>
                                <tr>
                                    <th style="<?= $th ?><?= $i === 0 ? ';width:38%' : '' ?>"><?= $label ?></th>
                                    <td><?= $value ?></td>
                                </tr>
<?php } ?>
                            </tbody>
                        </table>
                        <p style="margin:20px 0 0;text-align:center">Sent from <a href="<?= e(url('/')) ?>" target="_blank"><?= e(parse_url(url('/'), PHP_URL_HOST) ?: '') ?></a></p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

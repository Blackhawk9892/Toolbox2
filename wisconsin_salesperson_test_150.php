<?php
session_start();
echo "<p><a href=\"home.php\">Home Page</a></p>";
// Practice questions, not official DMV examination questions.
$bank = [
['What is the minimum age to obtain a Wisconsin motor vehicle salesperson license?','18 years old','16 years old','19 years old','21 years old'],
['Who administers Wisconsin motor vehicle salesperson licensing?','Wisconsin DMV Dealer and Agent Section','Department of Revenue','Local police','Department of Justice'],
['Where may a salesperson sell vehicles under their license?','For the dealer or qualifying dealer group for which they are licensed','Any dealership nationwide','Any dealership in Wisconsin','Only privately owned dealerships'],
['When does a salesperson license normally expire?','When the associated dealer license expires','On the salesperson birthday','Every December 31','Exactly one year after issuance'],
['Is a driver license required by the state to obtain a salesperson license?','No, although an employer may require one','Yes, always','Only for used vehicles','Only for new vehicles'],
['Which is a responsibility of a licensed salesperson?','Conduct business in good faith','Own a vehicle','Have a college degree','Have two years of experience'],
['Is another knowledge test normally required for a routine license renewal?','No','Yes, every time','Only after age 65','Every two years'],
['How long are passing test results valid for a first-time application?','Six months','30 days','90 days','One year'],
['What should you verify before allowing a customer to drive a vehicle?','A valid driver license','A down payment','A credit report','A signed purchase contract'],
['Which form is used to apply for a Wisconsin salesperson license?','MV2184','MV1','MV11','MV1046'],
['Which charges may generally be excluded from an advertised price when properly disclosed?','Taxes, title, registration and service fees','Mandatory dealer markup','Mandatory installed accessories','Hidden preparation charges'],
['May a gift be advertised as unconditionally free when a purchase is required?','No','Yes, always','Yes, if under $100','Yes, if explained only after purchase'],
['When advertising vehicles for sale and lease, what must a dealer do?','Clearly distinguish sale and lease offers','List all as sales','List only monthly payments','Explain only after signing'],
['What does MSRP stand for?','Manufacturer’s Suggested Retail Price','Minimum Sales Retail Price','Motor Vehicle Standard Retail Payment','Manufacturer’s Standard Registration Price'],
['May a dealer sell a new vehicle above or below MSRP?','Yes','No','Only with DMV approval','Only at model year end'],
['What belongs on a dealer supplemental price label?','Dealer-installed equipment and applicable price adjustments','Salesperson commission','Customer credit score','Dealer annual revenue'],
['What guide generally must be displayed on a used passenger vehicle offered for retail sale?','Wisconsin Buyers Guide','Previous owner insurance policy','Loan application','Salesperson application'],
['What is the purpose of the Wisconsin Buyers Guide?','Disclose condition, history and warranty information','Calculate payments','Determine commissions','Advertise insurance'],
['Must a dealer disclose material vehicle history it knows or should discover through reasonable care?','Yes','Only for expensive vehicles','Only under warranty','No'],
['What should a dealer display on a used vehicle not yet inspected for sale?','A notice that it has not been inspected for sale','A certified vehicle label','A warranty guarantee','A blank price tag'],
['What does an As-Is sale generally mean?','The dealer provides no warranty','A 30-day warranty is included','All repairs are covered','The vehicle has no defects'],
['Does an As-Is sale eliminate required disclosures?','No','Yes','Only for older vehicles','Only for cash sales'],
['When must a dealer generally provide the previous owner name and address to a prospective buyer?','When requested','Never','Only after sale','Only with DMV approval'],
['How is used vehicle condition normally evaluated for the Buyers Guide?','Visual inspection and test drive','Checking color','Reviewing original price','Salesperson opinion alone'],
['Must a dealer generally completely disassemble a vehicle to find hidden defects?','No','Yes, every vehicle','Yes, vehicles over five years old','Only trucks'],
['When does a signed purchase offer become a binding contract?','When properly accepted by the dealer','When the customer enters the showroom','When a price is quoted','When a test drive occurs'],
['How long does a dealer generally have to accept or reject a purchase offer?','Two working hours','30 minutes','24 hours','Three business days'],
['Can a customer withdraw an offer before dealer acceptance?','Yes','No','Only by paying a penalty','Only with DMV permission'],
['Can a dealer normally sell the vehicle to someone else while an offer is pending?','No','Yes','Only for a higher price','Only for cash'],
['Is there an automatic three-day cancellation period for a vehicle purchased at a dealership?','No','Yes','Only new vehicles','Only financed vehicles'],
['What should a dealer prepare when accepting a deposit toward a vehicle purchase?','A written motor vehicle purchase offer or contract','Insurance policy','Temporary plate','Salesperson application'],
['Where should promises to repair or install equipment be recorded?','Written purchase contract','Business card only','Driver license','Verbal promise only'],
['Which information belongs on a vehicle purchase contract?','Vehicle identification number','Salesperson home address','Customer credit score','Dealer advertising budget'],
['When may an agreed trade-in value be reconsidered under applicable contract terms?','If damage occurs, parts are removed or agreed mileage limits are exceeded','Whenever the dealer chooses','Whenever market prices fall','Whenever fuel is needed'],
['How should material changes to an accepted purchase contract be handled?','Obtain agreement and document changes with initials or a proper replacement contract','Erase original information','Change dealer copy only','Change without informing customer'],
['What is a dealership service fee?','A dealer-imposed fee, not a government tax','A federal tax','A state tax','A salesperson commission'],
['Who should receive copies of signed purchase documents?','The customer','Only the manager','Only DMV','Only the lender'],
['What is the purpose of a prelease agreement?','Arrange a future vehicle lease','Transfer title','Renew salesperson license','Cancel a warranty'],
['What is a consignment sale?','A dealer sells a vehicle on behalf of its owner','Only new vehicles','Only dealer-to-dealer sales','A sale without paperwork'],
['What is a lien?','A legal interest securing a debt','A recall','A registration fee','An extended warranty'],
['What document normally establishes legal ownership of a vehicle?','Certificate of title','Buyers Guide','Driver license','Insurance card'],
['What is the general validity period of a Wisconsin temporary plate issued to a qualifying purchaser?','90 days','30 days','120 days','One year'],
['What should an odometer disclosure accurately report?','Mileage and applicable mileage status','Selling price','Fuel economy','Customer income'],
['Is deliberately changing an odometer to misrepresent mileage legal?','No','Yes, with customer approval','Yes, on older vehicles','Yes, if verbally disclosed'],
['Can fraudulent or deceptive sales practices lead to license discipline?','Yes','No','Only for new vehicles','Only outside Wisconsin'],
['What should you do if your salesperson license is no longer valid?','Stop licensed sales activity until authorized','Continue selling until month end','Borrow another license','Sell only used cars'],
['What should you do when changing dealership employers?','Arrange the required licensing update before selling','Use the old license indefinitely','Apply for a driver license instead','Ignore the change'],
['Can a salesperson lend their license to a coworker?','No','Yes for one day','Yes with customer consent','Yes for cash sales'],
['What should you do if unsure whether an activity requires a license?','Consult Wisconsin DMV licensing guidance','Assume it is exempt','Ask the buyer to decide','Use another employee\'s name'],
['Who should be identified accurately in a dealership transaction?','The actual selling dealer','Any nearby dealer','The vehicle manufacturer only','The lender only'],
['What should a salesperson do if asked to falsify a document?','Refuse and report the issue appropriately','Follow the instruction','Sign a blank form','Destroy the original'],
['What is the safest response to a question about an unfamiliar legal requirement?','Check the current official guidance','Invent an answer','Promise an exception','Ignore the question'],
['Can a salesperson guarantee financing approval without lender confirmation?','No','Yes for new cars','Yes with a deposit','Yes if the buyer has a trade'],
['What is a VIN?','Vehicle identification number','Vehicle insurance notice','Verified interest number','Vehicle invoice net'],
['Why compare the VIN on documents with the vehicle?','To identify the correct vehicle','To calculate commission','To determine buyer income','To set interest rates'],
['What should you do if a VIN on a contract is incorrect?','Correct the paperwork before completion','Ignore it','Change the vehicle VIN','Ask the buyer to remember it'],
['What should an advertised mileage figure reflect?','Accurate available mileage information','An estimate chosen to attract buyers','The mileage of a similar car','Zero for every used car'],
['What should happen when an advertised vehicle is unavailable?','Accurately explain its availability','Pretend it is still available','Demand a deposit on it','Promise immediate delivery'],
['What is bait-and-switch advertising?','Using a misleading offer to lure buyers toward another purchase','Offering a genuine choice','Explaining a trade-in','Showing two available cars'],
['How should eligibility restrictions on an advertised rebate be presented?','Clearly and accurately','Only after signing','Hidden from buyers','As available to everyone'],
['What should a dealer do when advertising a limited-time offer?','Accurately state the applicable limits','Invent an expiration date','Hide the restrictions','Extend it secretly for selected buyers'],
['May a salesperson misrepresent a used car as new?','No','Yes if it looks new','Yes if mileage is low','Yes if detailed'],
['What should a claim of manufacturer certification be based on?','Actual qualification under the certification program','The salesperson\'s opinion','A clean interior','A high selling price'],
['How should an advertised down payment be described?','Clearly as a down payment, not the full price','As the total vehicle price','As a warranty','As a tax refund'],
['What should an advertised monthly payment not imply?','That all buyers automatically qualify','That financing has terms','That payments recur','That credit may be reviewed'],
['What should an advertised vehicle photograph not do?','Mislead buyers about the vehicle offered','Show its exterior','Show its interior','Identify its color'],
['What should a dealer do with a known inaccurate advertisement?','Correct it promptly','Continue using it','Blame the customer','Hide the correction'],
['What is a manufacturer rebate?','An incentive subject to its applicable terms','A mandatory state tax','A title fee','A dealer license'],
['What should a salesperson verify before promising a rebate?','The buyer and vehicle qualify','The buyer likes the color','The salesperson has a business card','The vehicle has fuel'],
['How should a mandatory dealer-installed accessory be represented?','Accurately in the applicable price disclosures','As optional when it is not','As a government tax','As free when charged'],
['What should a salesperson do when quoting an out-the-door price?','Identify the total and applicable charges accurately','Omit known mandatory charges','Quote only the down payment','Quote the trade value alone'],
['What does a Buyers Guide warranty disclosure help establish?','Whether and what dealer warranty coverage is offered','The customer\'s income','The salesperson\'s commission','The registration number'],
['What should a salesperson do if a Buyers Guide conflicts with a promised warranty?','Resolve the discrepancy in writing before sale','Ignore the guide','Hide the promise','Remove all documents'],
['Can a clean vehicle history report guarantee no prior damage?','No','Yes always','Yes for new tires','Yes for cash buyers'],
['What should a salesperson do about a known flood history?','Disclose it as required','Hide it if the carpet is clean','Call it routine maintenance','Wait until after sale'],
['What should a salesperson do about known structural damage?','Make required disclosures accurately','Conceal it with detailing','Describe it as a rebate','Ignore it if the car drives'],
['What should a salesperson do about a known odometer discrepancy?','Disclose the applicable mileage status accurately','Guess a lower mileage','Reset the odometer','Leave all records blank'],
['What does a salvage title indicate generally?','A title status reflecting qualifying prior damage or loss','A full factory warranty','A new vehicle','A paid loan'],
['What should a salesperson do with known title brands?','Disclose them as required','Hide them','Replace them with a stock number','Describe them as optional equipment'],
['What should you do when a customer asks about a known mechanical defect?','Explain it accurately and make required disclosures','Deny it','Promise it will disappear','Hide the inspection'],
['What is a vehicle recall?','A safety or compliance remedy campaign','A sales tax','A dealer rebate','A title transfer'],
['How should you answer whether a recall has been repaired?','Verify the vehicle-specific status','Assume all recalls are repaired','Guess from model year','Promise there are none'],
['What does a warranty deductible mean?','An amount the customer may owe for covered service','A title fee','A sales commission','A rebate'],
['What is a service contract generally?','An agreement for specified repair or service coverage','A driver license','A title brand','A sales tax'],
['Should a salesperson describe an optional service contract as mandatory when it is not?','No','Yes for used cars','Yes for financed cars','Yes with verbal consent'],
['What should a customer be told about warranty exclusions?','The applicable limitations accurately','That everything is covered regardless','That exclusions are secret','That exclusions are taxes'],
['What does a limited warranty mean?','Coverage subject to stated limits','Unlimited coverage forever','No written terms','Automatic insurance'],
['What should a salesperson do if warranty coverage is uncertain?','Verify the written terms','Guarantee all repairs','Guess the expiration date','Hide the warranty'],
['What does remaining factory warranty depend on?','The manufacturer\'s applicable coverage terms and vehicle history','The salesperson\'s commission','The buyer\'s favorite color','The dealership\'s hours'],
['Does an inspection guarantee that a vehicle will never break down?','No','Yes','Only for SUVs','Only for cash purchases'],
['What should a salesperson do if a customer requests an independent inspection?','Explain the dealer\'s arrangements accurately','Claim inspections are illegal','Invent a state fee','Guarantee the result'],
['What should a salesperson do with a written inspection finding?','Use it to make accurate required disclosures','Discard it to avoid disclosure','Change the finding','Show only the favorable items'],
['What is the purpose of a purchase contract?','Record the agreed transaction terms','Replace the driver license','Set the dealer\'s tax rate','Record only the commission'],
['Should a customer sign a purchase contract with material terms left blank?','No','Yes if busy','Yes if financing','Yes if trading'],
['What should the vehicle description on a contract identify?','The actual vehicle being purchased','Any vehicle on the lot','The customer\'s previous car only','The salesperson\'s car'],
['How should a cash down payment be recorded?','Accurately in the transaction documents','As a rebate','As a title fee','As a commission'],
['How should a trade-in allowance be recorded?','As the agreed trade-in amount','As the new car MSRP','As the interest rate','As the registration fee'],
['What is a trade-in payoff?','The amount needed to satisfy the existing loan','The new car price','The trade\'s paint cost','The salesperson\'s bonus'],
['What is negative equity?','The amount owed exceeds the trade-in value','The trade is worth more than the debt','The buyer has no loan','The dealer waives tax'],
['How should negative equity included in a new loan be handled?','Accurately disclosed in the transaction','Hidden in a fictitious rebate','Ignored','Described as free money'],
['What should a salesperson do before quoting a payoff as final?','Verify the payoff and applicable date','Use the original loan amount','Guess from monthly payments','Use the vehicle MSRP'],
['What should happen to a customer\'s deposit if a contract is not accepted?','Handle it according to applicable law and agreement','Always keep it as commission','Apply it to another buyer','Destroy the receipt'],
['What should a financing contingency explain?','The applicable conditions for the purchase','The salesperson\'s schedule','The vehicle color only','The dealer\'s rent'],
['What should a salesperson do if financing terms change?','Explain the change and obtain required agreement','Alter signed documents secretly','Deliver without disclosure','Hide the lender decision'],
['What does APR stand for?','Annual percentage rate','Annual purchase rebate','Approved price reduction','Automatic payment receipt'],
['What does the loan term describe?','The repayment period','The vehicle color','The title brand','The warranty deductible'],
['What is the amount financed?','The credit amount as disclosed in the financing agreement','The MSRP in every case','The dealer commission','The customer\'s annual salary'],
['What is a finance charge generally?','The disclosed cost of consumer credit in dollars','The vehicle\'s color surcharge','A registration number','A trade-in allowance'],
['Can a lower monthly payment result in higher total borrowing costs?','Yes','No','Only for cash buyers','Only for vehicles without titles'],
['What should a salesperson do before presenting estimated payments as final?','Verify the actual approved terms','Guess the rate','Hide the term','Assume approval'],
['What should a salesperson do if a customer declines an optional product?','Respect the decision and accurately document the transaction','Add it secretly','Call it a state tax','Forge consent'],
['What should a salesperson do if a buyer cannot understand a contract term?','Explain it accurately or seek qualified assistance','Pressure the buyer to sign','Hide the term','Invent a definition'],
['What should a salesperson do with an unsigned contract change?','Obtain required agreement before relying on it','Treat it as automatically accepted','Erase the original','Sign for the buyer'],
['What is a delivery date?','The agreed or expected date the vehicle is delivered','The vehicle model year','The loan interest rate','The title brand'],
['What should a salesperson do if promised delivery is delayed?','Inform the customer and follow the agreement','Hide the delay','Change the contract secretly','Promise an impossible date'],
['What should a salesperson do with a promised second key?','Document the promise accurately','Assume the customer will forget','Charge secretly','Delete the promise'],
['What should a salesperson do when a customer requests a receipt?','Provide the appropriate transaction receipt','Refuse all receipts','Use another buyer\'s receipt','Write a false amount'],
['What should a salesperson do with a customer\'s signature?','Obtain it honestly on the appropriate document','Copy it without permission','Forge it if convenient','Reuse it on unrelated forms'],
['What is a lease residual value?','The estimated end-of-lease vehicle value used in the agreement','The sales tax rate','The dealer license fee','The initial mileage'],
['What is a lease mileage allowance?','The permitted mileage under the lease terms','The engine size','The title fee','The buyer\'s credit score'],
['What may happen if a leased vehicle exceeds its mileage allowance?','Charges may apply under the lease','The title automatically transfers','The lease becomes free','The mileage is erased'],
['What should a salesperson explain about lease-end wear?','Applicable wear standards and potential charges','That damage is always free','That no inspection is possible','That wear is a tax'],
['Does leasing automatically give the customer ownership at the end?','No','Yes always','Only with low mileage','Only with a deposit'],
['What is a lease purchase option?','A contractual option to buy under stated terms','A mandatory tax','A dealer license','A repair order'],
['What should a salesperson disclose about early lease termination?','Applicable terms and possible charges','That it is always free','That it is illegal','That it is a rebate'],
['What should a salesperson distinguish when discussing leasing and financing?','Their different ownership and payment obligations','Only vehicle color','Only salesperson commission','Only the stock number'],
['What should a salesperson do with an existing lien on a trade?','Arrange proper payoff and title handling','Ignore it','Erase the lien from paperwork','Tell the buyer it vanishes automatically'],
['What does registration generally establish?','Authorization to operate the vehicle subject to applicable rules','A warranty','A loan approval','A dealer commission'],
['Does registration alone prove a loan has been paid?','No','Yes always','Only for trucks','Only for leases'],
['What should a salesperson do if title ownership is unclear?','Resolve the ownership issue before completing the transfer','Invent an owner','Ignore the issue','Use another vehicle\'s title'],
['What should a salesperson do if a title contains an error?','Follow the proper correction procedure','Erase it without authorization','Forge a replacement','Ignore it'],
['What is an odometer reading?','The displayed accumulated vehicle mileage','The fuel tank capacity','The engine displacement','The tire pressure'],
['What does an odometer disclosure of not actual mileage indicate?','The stated reading does not represent verified actual mileage','The vehicle is new','The loan is paid','The warranty is unlimited'],
['What should a salesperson do when mileage exceeds mechanical limits?','Use the applicable accurate disclosure status','Always report zero','Guess a lower figure','Hide the reading'],
['What should a salesperson do with a temporary plate?','Use it only as authorized under applicable rules','Lend it to unrelated drivers','Alter its expiration','Reuse it indefinitely'],
['What should a salesperson do with a customer\'s personal financial information?','Protect it and use it only for authorized purposes','Post it publicly','Share it with friends','Leave it in a public area'],
['What should a salesperson do before obtaining a credit report?','Ensure an appropriate lawful purpose and required authorization','Pull reports for curiosity','Use another customer\'s identity','Publish the report'],
['How should customers be treated when discussing financing?','Fairly and without unlawful discrimination','Differently based on protected characteristics','According to appearance alone','Only according to personal preference'],
['What should a salesperson do if identity theft is suspected?','Follow dealership verification and reporting procedures','Ignore the warning','Approve the transaction personally','Destroy identification records'],
['What should a salesperson do when a customer disputes a charge?','Review the documents and seek an accurate resolution','Invent a fee','Threaten the customer','Hide the contract'],
['What should a salesperson do when asked about a government fee?','Identify it accurately and distinguish it from dealer fees','Call all dealer fees taxes','Invent a DMV charge','Hide the amount'],
['What should a salesperson do when a customer asks for a copy of a signed agreement?','Provide the appropriate copy','Refuse automatically','Provide another customer\'s agreement','Remove agreed terms'],
['What should a salesperson do if a customer complains about an undisclosed defect?','Document the complaint and involve appropriate management','Delete the complaint','Deny it without review','Alter the inspection record'],
['What should a salesperson do if a manager asks them to mislead a customer?','Refuse to misrepresent the facts','Comply automatically','Hide the evidence','Blame another dealer'],
['What is the best source for current Wisconsin salesperson licensing rules?','Wisconsin DOT official guidance and applicable law','An old advertisement','A customer\'s guess','An unrelated state\'s rules'],
['What is the purpose of a vehicle stock number?','Identify inventory within the dealership','Replace the VIN on legal documents','Set the APR','Prove ownership'],
['What should a salesperson do if a customer asks whether a fee is refundable?','Verify the applicable agreement and rules','Always promise a refund','Always deny a refund','Invent a deadline'],
['What should a salesperson do when a vehicle has optional equipment not included in a quoted price?','Clearly explain the equipment and its cost','Hide the cost','Call it a state fee','Promise it is free without checking'],
['What should a salesperson do if a customer asks about fuel economy?','Use accurate ratings and explain actual mileage may vary','Guarantee identical mileage for everyone','Invent a rating','Use another model\'s rating'],
['What should a salesperson do if a buyer asks about a safety rating?','Use the correct vehicle\'s published rating if available','Invent a five-star rating','Use any model\'s rating','Guarantee no injuries']
];
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $ids = array_keys($bank); shuffle($ids); $ids = array_slice($ids, 0, 45);
    $order = []; foreach ($ids as $i) { $a = [1,2,3,4]; shuffle($a); $order[$i] = $a; }
    $_SESSION['wi_test_order'] = $order;
    $_SESSION['wi_test_token'] = bin2hex(random_bytes(32));
} else {
    if (!isset($_SESSION['wi_test_token'], $_SESSION['wi_test_order']) || !is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['wi_test_token'], $_POST['token'])) {
        http_response_code(409); exit('This test has expired or another test was opened. Please reopen the test page.');
    }
    if (isset($_POST['retake'])) { header('Location: '.$_SERVER['SCRIPT_NAME']); exit; }
}
$order = $_SESSION['wi_test_order'];
$selected = []; foreach ($order as $i => $a) { $selected[$i] = $bank[$i]; }
$submitted=$_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit_test']) && hash_equals($_SESSION['wi_test_token'], (string)($_POST['token'] ?? ''));
$answers=isset($_POST['answer']) && is_array($_POST['answer']) ? $_POST['answer'] : [];
$score=0; $answered=0;
foreach ($selected as $i=>$q) { if (isset($answers[$i]) && in_array($answers[$i], ['1','2','3','4'],true)) { $answered++; if ($answers[$i]==='1') $score++; } }
$number = 0;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Wisconsin Salesperson Practice Test</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#eef2f6;color:#172638;font:16px/1.5 Arial,sans-serif}main{max-width:850px;margin:auto;padding:20px}header,.question,.results,.progress{background:white;border:1px solid #d5dde6;border-radius:10px;padding:20px;margin-bottom:16px}h1{margin:0;font-size:28px}h2{font-size:21px;color:#163d65}h3{font-size:17px;margin:0 0 12px}label{display:block;padding:10px;border:1px solid #dce3eb;border-radius:6px;margin:7px 0;cursor:pointer}label:hover{background:#edf5ff}input[type=radio]{margin-right:10px}button{border:0;border-radius:6px;padding:11px 16px;background:#164b80;color:white;font:inherit;cursor:pointer}button.secondary{background:#e8eef5;color:#173b60}button:focus-visible,a:focus-visible{outline:3px solid #e6a000}progress{width:100%;height:16px;accent-color:#164b80}.progress{position:sticky;top:0;z-index:2;padding:12px 20px}.correct{background:#e8f5eb;padding:10px;border-left:4px solid #24753c}.wrong{background:#fff0ed;padding:10px;border-left:4px solid #b43b2e}.actions{display:flex;gap:10px;flex-wrap:wrap}.muted{color:#526273;font-size:14px}fieldset{border:0;padding:0;margin:0;min-width:0}legend{font-weight:bold;margin-bottom:8px}a{color:#164b80}@media(max-width:500px){main{padding:10px}header,.question{padding:14px}h1{font-size:23px}}@media print{button,.progress{display:none}.question{break-inside:avoid}body{background:white}}
</style></head><body><main>
<header><h1>Wisconsin DMV Salesperson Practice Test</h1><p>45 randomly selected questions from 150 | Passing score: 36 correct (80%)</p><p class="muted">Unofficial practice material, including general automotive sales knowledge. Questions have not been independently verified against the current manual. Verify licensing rules and legal requirements using the current <a href="https://wisconsindot.gov/" target="_blank" rel="noopener">Wisconsin DOT salesperson manual</a>. This is not the official DMV exam.</p></header>
<?php if ($submitted): ?>
<section class="results" id="results"><h2>Test results: <?= $score>=36?'PASS':'NOT PASSED' ?></h2><p><strong><?= $score ?> / 45 correct — <?= round($score/45*100,1) ?>%</strong></p><p>Incorrect: <?= $answered-$score ?> | Unanswered: <?= 45-$answered ?></p><p>Review the answers below.</p><form method="post"><input type="hidden" name="token" value="<?= h($_SESSION['wi_test_token']) ?>"><button name="retake" value="1">Retake Test</button></form></section>
<?php endif; ?>
<div class="progress"><strong id="progressText"><?= $submitted?$answered:0 ?> of 45 answered</strong><progress id="progressBar" max="45" value="<?= $submitted?$answered:0 ?>"></progress></div>
<form method="post" id="testForm"><input type="hidden" name="token" value="<?= h($_SESSION['wi_test_token']) ?>">
<?php foreach ($selected as $i=>$q): ?>

<section class="question"><fieldset><legend><?= ++$number ?>. <?= h($q[0]) ?></legend>
<?php foreach ($order[$i] as $k=>$a): ?><label><input type="radio" name="answer[<?= $i ?>]" value="<?= $a ?>" <?= $submitted && ($answers[$i]??'')===(string)$a?'checked':'' ?> <?= $submitted?'disabled':'' ?>><?= chr(65+$k) ?>. <?= h($q[$a]) ?></label><?php endforeach; ?></fieldset>
<?php if($submitted): ?><p class="<?= ($answers[$i]??'')==='1'?'correct':'wrong' ?>"><?= ($answers[$i]??'')==='1'?'Correct':(isset($answers[$i])?'Incorrect':'Unanswered') ?> — Correct answer: <?= h($q[1]) ?></p>
<?php else: ?><button type="button" class="secondary reveal" aria-expanded="false" aria-controls="answer-<?= $i ?>">Show Answer</button><p class="correct" id="answer-<?= $i ?>" hidden>Correct answer: <?= h($q[1]) ?></p><?php endif; ?></section>
<?php endforeach; ?>
<?php if(!$submitted): ?><div class="actions"><button type="submit" name="submit_test" value="1">Submit Test</button><button type="button" class="secondary" id="showAll">Show All Answers</button><button type="reset" class="secondary">Clear Answers</button></div><?php endif; ?></form>
<?php if($submitted): ?><form method="post"><input type="hidden" name="token" value="<?= h($_SESSION['wi_test_token']) ?>"><button name="retake" value="1">Retake Test</button></form><?php endif; ?>
</main><script>
const form=document.getElementById('testForm');
function update(){const n=form.querySelectorAll('input[type=radio]:checked').length;document.getElementById('progressText').textContent=n+' of 45 answered';document.getElementById('progressBar').value=n;return n;}
form.addEventListener('change',update);form.addEventListener('reset',()=>setTimeout(update,0));
form.addEventListener('submit',e=>{const n=update();if(n<45&&!confirm('You have '+(45-n)+' unanswered questions. Submit anyway?'))e.preventDefault();});
function reveal(b,show){document.getElementById(b.getAttribute('aria-controls')).hidden=!show;b.textContent=show?'Hide Answer':'Show Answer';b.setAttribute('aria-expanded',String(show));}
document.querySelectorAll('.reveal').forEach(b=>b.addEventListener('click',()=>reveal(b,b.getAttribute('aria-expanded')!=='true')));
const all=document.getElementById('showAll');if(all)all.addEventListener('click',()=>{const show=all.textContent==='Show All Answers';document.querySelectorAll('.reveal').forEach(b=>reveal(b,show));all.textContent=show?'Hide All Answers':'Show All Answers';});update();

</script></body></html>
<?php echo "<p><a href=\"home.php\">Home Page</a></p>";?>
<?php
require 'db.php';
$solidNav  = true;
$pageTitle = 'Book a slot';
$services  = $pdo->query("SELECT Service_id, Name, Price FROM services ORDER BY Name")->fetchAll();
$branches  = $pdo->query("SELECT Branch_id, Name FROM branches ORDER BY Name")->fetchAll();
require 'header.php';
?>
<section class="page-section" style="padding-top: 8rem;">
  <div class="container" style="max-width: 720px;">
    <div class="text-center mb-4">
      <h2 class="section-heading text-uppercase">Book a slot</h2>
      <h3 class="section-subheading text-muted">Pick a service, a branch and a time.</h3>
    </div>

    <div id="message"></div>

    <form id="bookingForm" novalidate>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="name">Your name *</label>
          <input class="form-control" id="name" name="name" maxlength="100">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="phone">Mobile number *</label>
          <input class="form-control" id="phone" name="phone" maxlength="10" inputmode="numeric" placeholder="10 digits">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="email">Email (optional)</label>
          <input class="form-control" id="email" name="email" type="email" maxlength="100">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="car_model">Car model</label>
          <input class="form-control" id="car_model" name="car_model" maxlength="100" placeholder="e.g. Maruti Swift">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="service_id">Service *</label>
          <select class="form-select" id="service_id" name="service_id">
            <option value="">Choose...</option>
            <?php foreach ($services as $s): ?>
              <option value="<?= (int)$s['Service_id'] ?>">
                <?= htmlspecialchars($s['Name']) ?> (₹<?= number_format($s['Price'], 2) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="branch_id">Branch *</label>
          <select class="form-select" id="branch_id" name="branch_id">
            <option value="">Choose...</option>
            <?php foreach ($branches as $b): ?>
              <option value="<?= (int)$b['Branch_id'] ?>"><?= htmlspecialchars($b['Name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="booking_date">Date *</label>
          <input class="form-control" id="booking_date" name="booking_date" type="date"
                 min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+60 days')) ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="slot">Time slot *</label>
          <select class="form-select" id="slot" name="slot">
            <option value="">Choose...</option>
            <option value="10:00">10:00 AM</option>
            <option value="12:00">12:00 PM</option>
            <option value="14:00">2:00 PM</option>
            <option value="16:00">4:00 PM</option>
          </select>
        </div>
      </div>
      <div class="text-center">
        <button class="btn btn-primary btn-xl text-uppercase" id="submitBtn" type="submit">Book now</button>
      </div>
    </form>
  </div>
</section>

<script>
const form = document.getElementById('bookingForm');
const box  = document.getElementById('message');
const btn  = document.getElementById('submitBtn');

function show(type, messages) {
  const div = document.createElement('div');
  div.className = 'alert alert-' + type;
  const ul = document.createElement('ul');
  ul.className = 'mb-0';
  messages.forEach(m => {
    const li = document.createElement('li');
    li.textContent = m;
    ul.appendChild(li);
  });
  div.appendChild(ul);
  box.replaceChildren(div);
  box.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function validate() {
  const f = form.elements;
  const errors = [];
  if (f['name'].value.trim().length < 2) errors.push('Please enter your name.');
  if (!/^[6-9]\d{9}$/.test(f['phone'].value.trim())) errors.push('Enter a valid 10-digit mobile number.');
  if (f['email'].value.trim() !== '' && !/^\S+@\S+\.\S+$/.test(f['email'].value.trim())) errors.push('Email is not valid.');
  if (f['service_id'].value === '') errors.push('Choose a service.');
  if (f['branch_id'].value === '') errors.push('Choose a branch.');
  if (f['booking_date'].value === '') {
    errors.push('Choose a date.');
  } else if (new Date(f['booking_date'].value + 'T00:00:00').getDay() === 0) {
    errors.push('Branches are closed on Sundays.');
  }
  if (f['slot'].value === '') errors.push('Choose a time slot.');
  return errors;
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const errors = validate();
  if (errors.length) { show('danger', errors); return; }

  btn.disabled = true;
  btn.textContent = 'Booking...';
  try {
    const res  = await fetch('book_submit.php', { method: 'POST', body: new FormData(form) });
    const data = await res.json();
    if (data.ok) {
      show('success', [data.message]);
      form.reset();
    } else {
      show('danger', data.errors || ['Something went wrong.']);
    }
  } catch (err) {
    show('danger', ['Network error. Please try again.']);
  }
  btn.disabled = false;
  btn.textContent = 'Book now';
});
</script>

<?php require 'footer.php'; ?>
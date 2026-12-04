<?php if ($pageKey === 'about'): ?>
  <section class="sim-hero mb-4">
    <div>
      <div class="sim-hero-eyebrow">ABOUT SIMORA</div>
      <h1 class="sim-hero-title">India's Curated <span>Multi-Vendor Marketplace</span></h1>
      <p class="text-muted mb-3">Founded with a vision to empower independent artisans, luxury boutiques, and modern lifestyle studios, SimOra brings together 2,500+ curated products across Ethnic Wear, Western Fashion, Kids, Footwear, Electronics, and Home Living.</p>
      <a href="<?= url('/shop') ?>" class="sim-btn-primary">Explore Collections <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=700&q=80" class="img-fluid rounded-4" style="max-height:290px;object-fit:cover;width:100%;" alt="About SimOra">
  </section>

  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="dash-kpi-card text-center"><div class="fs-2 fw-bold" style="color:var(--sim-accent)">2,500+</div><div class="small text-muted">Curated Products</div></div></div>
    <div class="col-md-3"><div class="dash-kpi-card text-center"><div class="fs-2 fw-bold" style="color:var(--sim-accent)">100%</div><div class="small text-muted">Verified Studios</div></div></div>
    <div class="col-md-3"><div class="dash-kpi-card text-center"><div class="fs-2 fw-bold" style="color:var(--sim-accent)">30-Day</div><div class="small text-muted">Easy Returns</div></div></div>
    <div class="col-md-3"><div class="dash-kpi-card text-center"><div class="fs-2 fw-bold" style="color:var(--sim-accent)">24/7</div><div class="small text-muted">Buyer Protection</div></div></div>
  </div>

  <div class="dash-kpi-card">
    <h4 class="fw-bold mb-3">Our Mission &amp; Marketplace Promise</h4>
    <p class="text-muted">Like leading next-generation commerce platforms, SimOra operates as a technology-first marketplace connecting verified independent sellers directly with buyers. Every studio undergoes KYC and quality verification before listing on SimOra.</p>
    <p class="text-muted mb-0">Whether you are shopping for a handloom Banarasi Silk Saree, a Lucknowi Chikankari Kurta, minimalist leather sneakers, or everyday electronics, SimOra guarantees transparent pricing, multi-vendor order tracking, and dedicated dispute resolution.</p>
  </div>

<?php elseif ($pageKey === 'contact'): ?>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="dash-kpi-card h-100">
        <h3 class="fw-bold mb-2">SimOra Help Center</h3>
        <p class="text-muted small mb-4">Need help with an order, refund, or seller onboarding? Reach out to our dedicated support desks.</p>
        <div class="mb-3 small"><strong>Customer Care (24x7):</strong><br>support@simora.com &bull; +91 1800-102-9988</div>
        <div class="mb-3 small"><strong>Seller Onboarding Desk:</strong><br>sellers@simora.com &bull; +91 22-4890-1122</div>
        <div class="mb-3 small"><strong>Grievance Officer:</strong><br>grievance@simora.com (Mon–Sat, 9 AM – 6 PM IST)</div>
        <div class="small"><strong>Registered Office:</strong><br>SimOra Commerce Pvt. Ltd., 450 Mercer St / Linking Road, Mumbai 400050</div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="dash-kpi-card">
        <h5 class="fw-bold mb-3">Submit a Support Ticket</h5>
        <form onsubmit="event.preventDefault(); Swal.fire('Ticket Created!', 'Our SimOra support team will respond within 24 hours.', 'success'); this.reset();">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label><input type="text" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Email Address</label><input type="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Order # (Optional)</label><input type="text" class="form-control" placeholder="SIM-XXXX"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Topic</label><select class="form-select"><option>Order &amp; Delivery</option><option>Returns &amp; Refunds</option><option>Seller Partnership</option><option>Account &amp; Billing</option></select></div>
            <div class="col-12"><label class="form-label small fw-semibold">Message</label><textarea rows="4" class="form-control" required></textarea></div>
            <div class="col-12"><button type="submit" class="sim-btn-primary">Submit Ticket</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php elseif ($pageKey === 'faq'): ?>
  <div class="dash-kpi-card">
    <h3 class="fw-bold mb-4">Frequently Asked Questions</h3>
    <div class="accordion" id="simFaq">
      <?php
        $faqs = [
          ['How does multi-vendor shipping work on SimOra?', 'When you order items from multiple independent studios in a single checkout, SimOra automatically splits your order into seller-specific suborders. Each studio ships their items directly to you, and you can track every package from your Customer Dashboard.'],
          ['What is SimOra\'s Return & Exchange Policy?', 'Most fashion, footwear, and lifestyle items are eligible for a 30-day return or exchange if unused, unwashed, and with original tags intact.'],
          ['How do I cancel an order?', 'You can cancel any order in "Pending" or "Confirmed" status directly from your Customer Dashboard under My Orders with one click.'],
          ['How do I become a verified seller on SimOra?', 'Click "Sell on SimOra", fill out your studio details and bank information, and submit your application. Our Super Admin team reviews and approves studios within 24–48 hours.'],
          ['Are Cash on Delivery (COD) and online payments supported?', 'Yes. SimOra supports Cash on Delivery (COD) as well as instant online checkout.'],
        ];
        foreach ($faqs as $i => [$q, $a]):
      ?>
      <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
        <h2 class="accordion-header"><button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"><?= e($q) ?></button></h2>
        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#simFaq"><div class="accordion-body text-muted small"><?= e($a) ?></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

<?php elseif ($pageKey === 'shipping'): ?>
  <div class="dash-kpi-card">
    <h3 class="fw-bold mb-3">Shipping &amp; Delivery Policy</h3>
    <p class="text-muted">SimOra partners with leading logistics providers to deliver across metro and non-metro pin codes.</p>
    <h6 class="fw-bold mt-4">1. Shipping Charges</h6>
    <p class="text-muted small">Orders above <strong>$99.00</strong> qualify for <strong>Free Standard Shipping</strong>. Orders below $99.00 incur a flat $9.99 delivery fee.</p>
    <h6 class="fw-bold mt-3">2. Estimated Delivery Timelines</h6>
    <ul class="text-muted small">
      <li>Metro Cities: 2–4 business days</li>
      <li>Rest of Country: 4–7 business days</li>
      <li>Made-to-Order Ethnic Wear: 5–9 business days</li>
    </ul>
    <h6 class="fw-bold mt-3">3. Multi-Seller Packaging</h6>
    <p class="text-muted small mb-0">If your cart contains products from different studios, they may arrive in separate packages at no extra shipping cost.</p>
  </div>

<?php elseif ($pageKey === 'returns'): ?>
  <div class="dash-kpi-card">
    <h3 class="fw-bold mb-3">Return, Replacement &amp; Refund Policy</h3>
    <h6 class="fw-bold mt-3">1. 30-Day Return Window</h6>
    <p class="text-muted small">Customers can request a return within 30 days of delivery for damaged, defective, wrong-size, or significantly different items.</p>
    <h6 class="fw-bold mt-3">2. Non-Returnable Categories</h6>
    <p class="text-muted small">Opened beauty/skincare products, innerwear, and custom-tailored bridal outfits are non-returnable unless damaged on arrival.</p>
    <h6 class="fw-bold mt-3">3. Refund Processing</h6>
    <p class="text-muted small mb-0">Once the returned item passes quality check, refunds are initiated within 3–5 business days to your original payment method.</p>
  </div>

<?php elseif ($pageKey === 'privacy'): ?>
  <div class="dash-kpi-card">
    <h3 class="fw-bold mb-3">Privacy Policy</h3>
    <p class="text-muted small">Last Updated: <?= date('F Y') ?>. SimOra Commerce Pvt. Ltd. ("SimOra") is committed to protecting your personal data.</p>
    <h6 class="fw-bold mt-3">1. Information We Collect</h6>
    <p class="text-muted small">We collect your name, email address, phone number, shipping/billing addresses, order history, and device/session metadata solely to fulfill orders and secure your account.</p>
    <h6 class="fw-bold mt-3">2. Password &amp; Payment Security</h6>
    <p class="text-muted small">All passwords are hashed using BCRYPT (`password_hash()`). We never store plaintext passwords or raw card numbers. All forms are protected by CSRF tokens and PDO prepared statements.</p>
    <h6 class="fw-bold mt-3">3. Data Sharing</h6>
    <p class="text-muted small">Your shipping name, address, and phone number are shared only with the specific verified seller(s) fulfilling your order and our logistics partners.</p>
    <h6 class="fw-bold mt-3">4. Your Rights &amp; Grievance Officer</h6>
    <p class="text-muted small mb-0">You may update or delete your profile and saved addresses anytime from your Customer Dashboard, or contact <strong>grievance@simora.com</strong>.</p>
  </div>

<?php else: ?>
  <div class="dash-kpi-card">
    <h3 class="fw-bold mb-3">Terms &amp; Conditions of Use</h3>
    <p class="text-muted small">Welcome to SimOra. By accessing or purchasing on SimOra, you agree to the following terms:</p>
    <h6 class="fw-bold mt-3">1. Marketplace Platform Role</h6>
    <p class="text-muted small">SimOra is an online multi-vendor marketplace connecting independent sellers with buyers. Each seller is responsible for product authenticity, inventory, and fulfillment.</p>
    <h6 class="fw-bold mt-3">2. Account &amp; Security</h6>
    <p class="text-muted small">You are responsible for maintaining the confidentiality of your account credentials. Accounts violating marketplace policies may be suspended by the Super Admin.</p>
    <h6 class="fw-bold mt-3">3. Pricing &amp; Coupons</h6>
    <p class="text-muted small">Prices are set by individual sellers and displayed inclusive of applicable platform terms. Promotional coupons are subject to minimum order values and expiration dates.</p>
    <h6 class="fw-bold mt-3">4. Governing Law</h6>
    <p class="text-muted small mb-0">These terms are governed by applicable e-commerce and consumer protection laws.</p>
  </div>
<?php endif; ?>

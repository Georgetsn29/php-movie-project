<?php include 'includes/header.php'; ?>

<div class="contact-wrapper">
    <div class="contact-header">
        <h2>კონტაქტი</h2>
        <p>გაქვთ კითხვები ან გსურთ ჩვენთან თანამშრომლობა? მოგვწერეთ ნებისმიერ დროს.</p>
    </div>

    <div class="contact-container">
        <div class="contact-info">
            <h3>საკონტაქტო ინფორმაცია</h3>
            <p>კინომოყვარულთა მხარდაჭერის გუნდი მზადაა დაგეხმაროთ 24/7 რეჟიმში.</p>
            
            <div class="info-links">
                <div class="info-item">
                    <span class="icon">📍</span>
                    <div>
                        <h4>მისამართი</h4>
                        <p>შოთა რუსთაველის გამზირი, თბილისი</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <span class="icon">📧</span>
                    <div>
                        <h4>ელ-ფოსტა</h4>
                        <p>support@movieportal.ge</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <span class="icon">📞</span>
                    <div>
                        <h4>ტელეფონი</h4>
                        <p>+995 322 00 00 00</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-form-box">
            <form action="" method="POST" class="actual-contact-form">
                <div class="form-group">
                    <label for="name">სახელი</label>
                    <input type="text" id="name" name="name" required placeholder="ჩაწერეთ სახელი">
                </div>

                <div class="form-group">
                    <label for="email">ელ-ფოსტა</label>
                    <input type="email" id="email" name="email" required placeholder="example@gmail.com">
                </div>

                <div class="form-group">
                    <label for="subject">თემა</label>
                    <input type="text" id="subject" name="subject" required placeholder="წერილის თემა">
                </div>

                <div class="form-group">
                    <label for="message">შეტყობინება</label>
                    <textarea id="message" name="message" rows="5" required placeholder="მოგვწერეთ დეტალურად..."></textarea>
                </div>

                <button type="submit">გაგზავნა</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
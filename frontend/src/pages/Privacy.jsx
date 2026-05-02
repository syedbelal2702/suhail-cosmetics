import React from 'react';
import { Container } from 'react-bootstrap';
import './Privacy.css';

const Privacy = () => {
  return (
    <div className="privacy-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Privacy & cookie policy</span>
        </div>

        {/* Page Title */}
        <h1 className="privacy-title">Privacy & cookie policy</h1>

        {/* Privacy Content */}
        <div className="privacy-content">
          
          {/* Privacy Policy Section */}
          <section className="privacy-section">
            <h2 className="section-title">Privacy Policy</h2>
            <p className="section-text">
              We respect the privacy of our customers and the visitors of our website. Visitors may provide personal data to us actively, for example by submitting information through a contact form on the website, a reaction on a blog post, an e-mail you send to us or during a phone call. You may provide certain personal data to us passively, by visiting our website. For example your IP-address will normally automatically be stored in our web server logs. We implement appropriate technical and organizational security measures to protect your personal data from loss and unlawful processing. We keep backups of our data at a secure location and we strive to use encryption whenever this is feasible.
            </p>
          </section>

          {/* General Purposes Section */}
          <section className="privacy-section">
            <h2 className="section-title">General purposes</h2>
            <p className="section-text">
              We process your personal data for the general purpose of concluding agreements with you regarding our legal services and to perform our obligations under such agreements. We may also process personal data in order to manage and expand our customer base. If you have previously purchased certain services from us, we may provide you with information about related services and may ask whether you are interested in receiving them. Which of your specific data is processed by us and why, depends on how you are using our website and what services you are receiving from us.
            </p>
          </section>

          {/* Personal Data Section */}
          <section className="privacy-section">
            <h2 className="section-title">Personal data that we process</h2>
            <p className="section-text">
              We process your personal data by using our services and / or by providing it to us yourself. Below is an overview of the personal data we process:
            </p>
            <ul className="data-list">
              <li>Full name</li>
              <li>Phone number</li>
              <li>E-mail address</li>
              <li>Company name</li>
              <li>Chamber of Commerce number</li>
              <li>IP-address</li>
              <li>Tax/VAT number</li>
              <li>Full Address</li>
              <li>Province</li>
              <li>Country</li>
            </ul>
          </section>

          {/* Special Personal Data Section */}
          <section className="privacy-section">
            <h2 className="section-title">Special and / or sensitive personal data that we process</h2>
            <p className="section-text">
              Our website and / or service does not intend to collect data about website visitors who are younger than 16 years. Unless they have permission from parents or guardians. However, we can not check if a visitor is older than 16. We encourage parents to be involved in the online activities of their children, in order to prevent data about children being collected without parental consent. If you are convinced that we have collected personal information about a minor without this permission, please contact us via info@suhailcosmetics.com, then we will delete this information.
            </p>
          </section>

          {/* Purpose Section */}
          <section className="privacy-section">
            <h2 className="section-title">For what purpose and on what basis we process personal data</h2>
            <p className="section-text">
              Suhail Cosmetics processes your personal data for the following purposes:
            </p>
            <ul className="data-list">
              <li>To call or e-mail you if necessary and to be able to carry out our services or to respond to a message from you on our website.</li>
              <li>To process your order and verify your payment.</li>
              <li>To be able to deliver your product.</li>
              <li>Process your order in our accounting.</li>
              <li>Verify that you are a business customer and so we can deliver VAT-free to foreign customers.</li>
              <li>We keep your IP address so that we know you were on the website, in order to continue offering you a good website and to be able to block certain IP addresses. In Google Analytics, your IP address is anonymised.</li>
            </ul>
          </section>

          {/* Automated Decision-Making Section */}
          <section className="privacy-section">
            <h2 className="section-title">Automated decision-making</h2>
            <p className="section-text">
              Suhail Cosmetics does not make decisions based on automated processing on matters that can have (significant) consequences for people. These decisions are taken by computer programs or systems, without a person (for example, a Suhail Cosmetics employee) sitting between them.
            </p>
          </section>

          {/* Storage Period Section */}
          <section className="privacy-section">
            <h2 className="section-title">How long we store personal data</h2>
            <p className="section-text">
              Suhail Cosmetics does not store your personal data for longer than is strictly necessary to realize the purposes for which your data is collected. We keep your data during the mandatory storage period of 7 years. Order data older than 7 years is automatically made anonymous after this period.
            </p>
          </section>

          {/* Sharing Data Section */}
          <section className="privacy-section">
            <h2 className="section-title">Sharing personal data with third parties</h2>
            <p className="section-text">
              Suhail Cosmetics does not sell your information to third parties and only provides it if this is necessary for the execution of our agreement with you or to comply with a legal obligation. With companies that process your data in our order, we conclude a processor agreement to ensure the same level of security and confidentiality of your data. Suhail Cosmetics remains responsible for these processing operations.
            </p>
          </section>

          {/* Cookies Section */}
          <section className="privacy-section">
            <h2 className="section-title">Cookies</h2>
            <p className="section-text">
              Whenever you visit our website, your IP-address will automatically be stored in our web server logs. This is necessary to enable us to properly manage and troubleshoot the web server. We do not use your IP address to follow your activities online. We are normally not able to link your IP-address to your name, address or other identifying information, unless you have actively submitted such information to us and keep using the same IP address. Our standard retention term for server logs is 6 months.
            </p>
            <p className="section-text">
              When you visit our website for the first time, you will be shown a small pop-up asking you to accept our use of certain cookies and plugins. By clicking 'accept' you give us your consent to use all cookies and plugins as described in the pop-up and in this privacy policy. If you give us your consent through the cookie settings, we use Google Analytics to generate and view general statistics about how our website is used by the public at large. The analytics programs and cookies that we use do not track what specific visitors are doing on our website. For more privacy information about Google Analytics, please see the Google Analytics privacy overview.
            </p>
            <p className="section-text">
              Our website contains buttons to share, like or promote certain things, through social media. The code for these buttons is supplied by the social media themselves, and normally includes the placement and use of a cookie that is set automatically. We have made sure that these cookies will not be placed, unless you actually click on one of these buttons, or unless you have set your cookie settings to allow social media cookies. Please read the privacy policies of Facebook, Google, and Instagram if you would like to know more about how these companies may use your personal data.
            </p>
            <p className="section-text">
              The following cookies are being used:
            </p>
            
            <div className="cookie-table">
              <div className="cookie-row header">
                <div className="cookie-name">Cookie</div>
                <div className="cookie-function">Function</div>
                <div className="cookie-duration">Storage period</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">PHPSESSID</div>
                <div className="cookie-function">During the visit, this cookie keeps track of which pages you visit and the searches made.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">_ga</div>
                <div className="cookie-function">Google Analytics - Registers a unique ID that generates statistical data of how the user uses the website.</div>
                <div className="cookie-duration">2 years</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">_gat</div>
                <div className="cookie-function">Google Analytics - Is used by Google Analytics to regulate the amount of applications.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">_gid</div>
                <div className="cookie-function">Google Analytics - Registers a unique ID that generates statistical data of how the user uses the website.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">form_key</div>
                <div className="cookie-function">Stores randomly generated key used to prevent forged requests</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">mage-cache-sessid</div>
                <div className="cookie-function">Magento - Facilitates caching of content on the browser to make pages load faster.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">mage-cache-storage</div>
                <div className="cookie-function">Magento - Facilitates caching of content on the browser to make pages load faster.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">mage-cache-storage-section-invalidation</div>
                <div className="cookie-function">Magento - Facilitates caching of content on the browser to make pages load faster.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">mage-translation-file-version, mage-translation-storage</div>
                <div className="cookie-function">Magento - Facilitates translation of content to other languages.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
              <div className="cookie-row">
                <div className="cookie-name">product_data_storage, recently_compared_product, recently_compared_product_previous, recently_viewed_product, recently_viewed_product_previous, section_data_ids, store</div>
                <div className="cookie-function">Magento - Temporary information of your session. This information is needed to optimize the speed of the website.</div>
                <div className="cookie-duration">Until the end of the session</div>
              </div>
            </div>

            <p className="section-text">
              You can control and/or delete cookies as you wish. If you need further explanation or details, please see AllAboutCookies.org. You can delete all cookies that are already on your computer and you can set most browsers to prevent them from being placed. If you do this, however, you may have to manually adjust some preferences every time you visit a site and some services and functionalities may not work.
            </p>
          </section>

          {/* Communication Section */}
          <section className="privacy-section">
            <h2 className="section-title">Communication</h2>
            <p className="section-text">
              If you submit a contact form or order form on the website, or send us an e-mail, then we use this information to respond to you. We store the communication between us until we believe it is no longer relevant. Communications between you and us will be treated confidentially, in accordance with our general terms and conditions. As legal advisors, our communications with our clients are protected by legal privilege.
            </p>
          </section>

          {/* Newsletter Section */}
          <section className="privacy-section">
            <h2 className="section-title">Mailing / News letters</h2>
            <p className="section-text">
              We offer a newsletter containing information and developments concerning hair and cosmetics, and related issues/ products. We will only add your e-mail address to our list of newsletter subscribers with your explicit consent. Every newsletter contains a link by which you can unsubscribe from our newsletters. We do not sell or disclose the subscriber base of our news letters to third parties.
            </p>
          </section>

          {/* Right to Change Section */}
          <section className="privacy-section">
            <h2 className="section-title">Right to change</h2>
            <p className="section-text">
              We reserve the right to change this privacy policy. Updated policies will be published on this website.
            </p>
          </section>

          {/* Right of Inspection Section */}
          <section className="privacy-section">
            <h2 className="section-title">Right of inspection, correction and removal</h2>
            <p className="section-text">
              You have the right to know, upon your request, which of your personal data is actually processed by us, if any. If any personal data we may have of you is incorrect, you may require us to correct it or remove it. If you do not want to receive any information from us about our services or products, please contact us.
            </p>
          </section>

          {/* Contact Section */}
          <section className="privacy-section">
            <h2 className="section-title">Contact</h2>
            <p className="section-text">
              For any questions or requests about your privacy and our privacy policy, please contact us by e-mail through info@SuhailCosmetics.com or by mail at the following address:
            </p>
            <div className="contact-address">
              <p><strong>Suhail Trading BV</strong></p>
              <p>PO Box 1340</p>
              <p>2130EK Hoofddorp</p>
              <p>The Netherlands</p>
            </div>
          </section>
        </div>
      </Container>
    </div>
  );
};

export default Privacy;
import React from 'react';
import { Container } from 'react-bootstrap';
import './Terms.css';

const Terms = () => {
  return (
    <div className="terms-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Terms and Conditions</span>
        </div>

        {/* Page Title */}
        <h1 className="terms-title">Terms and Conditions</h1>

        {/* Terms Content */}
        <div className="terms-content">
          
          {/* Introduction Section */}
          <section className="terms-section">
            <h2 className="section-title">Introduction</h2>
            <p className="section-text">
              These are our General Terms and Conditions. These General Terms and Conditions always apply when you use our Website or place an order through our Website, and they contain important information for you as a buyer. Please read them carefully. We also recommend that you save or print these General Terms and Conditions so that you can consult them at a later time.
            </p>
          </section>

          {/* Definitions Section */}
          <section className="terms-section">
            <h2 className="section-title">Definitions</h2>
            <div className="definition-list">
              <p><strong>Suhail Cosmetics:</strong> based in Hoofddorp and registered with the Chamber of Commerce under file number 80728685, trading as Suhail Trading BV.</p>
              <p><strong>Website:</strong> the Website of Suhail Trading BV, to be found on www.SuhailCosmetics.com and all of its subdomains.</p>
              <p><strong>Client:</strong> the natural person or corporation acting in the performance of a profession or business who enters into an agreement with Suhail Trading BV and/or is registered on the Website.</p>
              <p><strong>Agreement:</strong> any arrangement or agreement between Suhail Trading BV and the Client of which the General Terms and Conditions are an integral part.</p>
              <p><strong>General Terms and Conditions:</strong> these General Terms and Conditions.</p>
            </div>
          </section>

          {/* Applicability Section */}
          <section className="terms-section">
            <h2 className="section-title">Applicability of the General Terms and Conditions</h2>
            <p className="section-text">
              The General Terms and Conditions apply to all offers, agreements and deliveries of Suhail Trading BV, unless explicitly agreed otherwise in writing.
            </p>
            <p className="section-text">
              If the Client in his order, confirmation or any other communication alleging acceptance of the General Terms and Provisions includes any provisions that differ from, or are not in included the General Terms and Conditions, such provisions will only be binding upon Suhail Trading BV if and in so far as Suhail Trading BV has accepted them in writing.
            </p>
          </section>

          {/* Prices and Information Section */}
          <section className="terms-section">
            <h2 className="section-title">Prices and information</h2>
            <p className="section-text">
              All prices posted on the Website and in other materials originating from Suhail Trading BV exclude taxes and other levies imposed by the government, unless stated otherwise on the website.
            </p>
            <p className="section-text">
              If shipping costs are charged, these will be clearly stated in good time before the contract is concluded. These costs will also be displayed separately in the ordering process.
            </p>
            <p className="section-text">
              The content of the Website is composed with the greatest care. Suhail Trading BV cannot, however, guarantee that all information on the Website is correct and complete at all times. All prices and other information posted on the Website and in other materials originating from Suhail Trading BV are subject to obvious programming and typing errors.
            </p>
            <p className="section-text">
              Suhail Cosmetics cannot be held responsible for deviations in colour that result from the quality of the colours displayed on the screen.
            </p>
          </section>

          {/* Conclusion of the Agreement Section */}
          <section className="terms-section">
            <h2 className="section-title">Conclusion of the Agreement</h2>
            <p className="section-text">
              The Agreement will be deemed to be concluded at the moment the Client accepts the offer of Suhail Trading BV subject to the conditions laid down by Suhail Trading BV.
            </p>
            <p className="section-text">
              If the Client has accepted the offer by electronic means, Suhail Trading BV will confirm receipt of acceptance of the offer by electronic means without delay. Until such receipt of acceptance is confirmed, the Client will have the possibility to dissolve the Agreement.
            </p>
            <p className="section-text">
              If it is found that, in accepting or otherwise entering into the Agreement, the Client has provided incorrect data, Suhail Trading BV will have the right demand fulfilment of the Client's obligations until the correct data is received.
            </p>
            <p className="section-text">
              Suhail Trading BV has the right to refuse orders from clients who do not act in the exercise of their profession or business.
            </p>
          </section>

          {/* Registration Section */}
          <section className="terms-section">
            <h2 className="section-title">Registration</h2>
            <p className="section-text">
              To make optimum use of the Website, the Client can register using the registration form/the account sign-in option on the Website.
            </p>
            <p className="section-text">
              During the registration process, the Client will be asked to choose a user name and password with which he can log on to the Website. The Client alone is responsible for choosing a sufficiently reliable password.
            </p>
            <p className="section-text">
              The Client must keep its login credentials, user name and password strictly confidential. Suhail Trading BV cannot be held liable for any misuse of the login credentials and is always entitled to assume that the Client who logs on to the Website is the party that it professes to be. The Client is responsible for and bears the full risk of any and all actions and transactions performed via the Client's account.
            </p>
            <p className="section-text">
              If the Client knows or has reason to suspect that its login details have become available to unauthorised parties, it will be required to change its password as soon as possible and/or to notify Suhail Trading BV accordingly so as to allow Suhail Trading BV to take appropriate measures.
            </p>
          </section>

          {/* Execution of the Agreement Section */}
          <section className="terms-section">
            <h2 className="section-title">Execution of the Agreement</h2>
            <p className="section-text">
              As soon as Suhail Trading BV has received the order, it will send the products to the Client without delay and with due regard for the provisions of paragraph 3 of this article.
            </p>
            <p className="section-text">
              Suhail Trading BV is authorised to engage third parties in the fulfilment of its obligations under the Agreement.
            </p>
            <p className="section-text">
              Well ahead of the date on which the Agreement is signed, information will be posted on the Website which clearly describes the manner in which and the term within which the products will be delivered. If no delivery term has been agreed or stated, the products will be delivered within 30 days at the latest.
            </p>
            <p className="section-text">
              If Suhail Trading BV is unable to deliver the products within the agreed term, it will notify the Client accordingly. In that case the Client can decide either to agree to a new delivery date or to dissolve the Agreement without incurring any costs.
            </p>
            <p className="section-text">
              Suhail Trading BV advises the Client to inspect the products upon delivery and to report any defects within an appropriate period, preferably in writing or by email. For further details, see the article about guarantee and conformity.
            </p>
            <p className="section-text">
              The risks associated with the products will transfer to the Client as soon as the products are delivered at the agreed delivery address.
            </p>
            <p className="section-text">
              If the ordered product can no longer be supplied, Suhail Trading BV is entitled to deliver a product which is comparable in nature and quality to the ordered product. In that case, the Client will have the right to dissolve the Agreement without incurring any costs and to return the product free of charge.
            </p>
          </section>

          {/* Payment Section */}
          <section className="terms-section">
            <h2 className="section-title">Payment</h2>
            <p className="section-text">
              The Client shall pay the amounts due to Suhail Trading BV in accordance with the ordering procedure and any payment methods indicated on the Website. Suhail Trading BV is free to offer any payment method of its choice and may change these methods at any time.
            </p>
          </section>

          {/* Warranties and Conformity Section */}
          <section className="terms-section">
            <h2 className="section-title">Warranties and conformity</h2>
            <p className="section-text">
              Suhail Trading BV warrants that the products satisfy the Agreement, the specifications laid down in the offer, the reasonable requirements of soundness and/or usability and the statutory provisions and/or government regulations that are in force on the date the Agreement is signed. If specifically agreed, Suhail Trading BV will also warrant that the product is suitable for purposes other than its normal use. In all other cases, the product is suitable for normal use only.
            </p>
            <p className="section-text">
              If the delivered product fails to satisfy the Agreement at delivery, Suhail Trading BV must be notified thereof no later than 24 hours after delivery. Should the Client fail to do so, it is no longer entitled to have the product repaired, replaced etc. should the product delivered be defective.
            </p>
            <p className="section-text">
              If Suhail Trading BV deems the complaint to be well-founded, the products concerned will be repaired, replaced or (partially) refunded in consultation with the Client.
            </p>
          </section>

          {/* Complaints Handling Procedure Section */}
          <section className="terms-section">
            <h2 className="section-title">Complaints handling procedure</h2>
            <p className="section-text">
              If the Client has any grievances in connection with a product (in accordance with the article on warranties and conformity) and/or about other aspects of Suhail Trading BV's service, it can submit a complaint by telephone, by email or by post. See the contact details at the bottom of the General Terms and Conditions.
            </p>
            <p className="section-text">
              Suhail Trading BV will respond to the complaint as soon as possible, and in any case within 14 days after having received it. If it is not yet possible for Suhail Trading BV to formulate a substantive reaction to the complaint by that time, Suhail Trading BV will confirm receipt of the complaint within 14 days after having received it and give an indication of the term within which it expects to be able to give a substantive or definitive reaction to the Client's complaint.
            </p>
          </section>

          {/* Liability Section */}
          <section className="terms-section">
            <h2 className="section-title">Liability</h2>
            <p className="section-text">
              The total liability of Suhail Trading BV in respect of the Client due to an attributable failure to perform the Agreement is limited to compensation not exceeding the price stipulated for that particular Agreement (including VAT).
            </p>
            <p className="section-text">
              The liability of Suhail Trading BV in respect of the Client for indirect damage or loss, which in any case includes – but is explicitly not limited to – consequential damage, lost profit, lost savings, loss of data and damage due to business interruption, is excluded.
            </p>
            <p className="section-text">
              Aside from the cases referred to in the two previous paragraphs of this Article, Suhail Trading BV is not subject to any liability at all in respect of the Client for damages, irrespective of the ground on which the action for damages is based. The restrictions set out in this Article, will, however, cease to apply if and insofar as the damage or loss is the result of an intentional act or gross negligence on the part of Suhail Trading BV.
            </p>
            <p className="section-text">
              Suhail Trading BV will only be liable to the Client on account of an attributable failure in the performance of an agreement if the Client issues a proper notice of default to Suhail Trading BV without delay stipulating a reasonable period of time in which to remedy the failure, and Suhail Trading BV also continues to fail to perform its obligations after that period. The notice of default must contain a description of the failure in as much detail as possible to enable Suhail Trading BV to provide an adequate response.
            </p>
            <p className="section-text">
              Any event giving right to compensation is always subject to the condition that the Client reports the damage or loss in writing to Suhail Trading BV as soon as possible, but no later than within 30 days after the damage or loss has arisen.
            </p>
            <p className="section-text">
              In the event of force majeure Suhail Trading BV is not liable to pay compensation for any damage or loss the Client has incurred as a result.
            </p>
          </section>

          {/* Retention of Title Section */}
          <section className="terms-section">
            <h2 className="section-title">Retention of title</h2>
            <p className="section-text">
              As long as the Client has not made any full payment on the total amount agreed Suhail Trading BV will retain ownership of all the goods delivered.
            </p>
          </section>

          {/* Personal Details Section */}
          <section className="terms-section">
            <h2 className="section-title">Personal details</h2>
            <p className="section-text">
              Suhail Trading BV will process the Client's personal details in accordance with the privacy statement published on the Website.
            </p>
          </section>

          {/* Final Provisions Section */}
          <section className="terms-section">
            <h2 className="section-title">Final provisions</h2>
            <p className="section-text">
              This agreement is governed by the laws of the country of establishment of the webshop.
            </p>
            <p className="section-text">
              Insofar as not dictated otherwise by mandatory law, any disputes ensuing from the Agreement will be submitted to the competent Dutch court in the district where Suhail Trading BV has its registered office.
            </p>
            <p className="section-text">
              If any provision set out in these General Terms and Conditions should prove to be void, this will not affect the validity of the General Terms and Conditions as a whole. In that case, the Parties will lay down one or more new provisions in replacement which will reflect the original provision as much as is possible under the law.
            </p>
            <p className="section-text">
              The term 'written' in these General Terms and Conditions also refers to communication by email and fax, provided that the sender's identity and the integrity of the email message have been sufficiently established.
            </p>
          </section>

          {/* Contact Details Section */}
          <section className="terms-section">
            <h2 className="section-title">Contact details</h2>
            <p className="section-text">
              Should you have any questions, complaints or comments after reading these General Terms and Conditions, please contact us by email or letter.
            </p>
            <div className="contact-details">
              <p><strong>Suhail Trading BV</strong></p>
              <p>Willem Brocadesdreef 2</p>
              <p>2132PV, Hoofddorp</p>
              <p>The Netherlands</p>
              <p>T: 0031 (0) 23 554 23 23</p>
              <p>E: Info@SuhailCosmetics.com</p>
            </div>
          </section>
        </div>
      </Container>
    </div>
  );
};

export default Terms;
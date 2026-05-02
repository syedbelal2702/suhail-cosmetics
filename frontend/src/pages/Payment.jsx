import React from 'react';
import { Container } from 'react-bootstrap';
import './Payment.css';

const Payment = () => {
  return (
    <div className="payment-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Payment</span>
        </div>

        {/* Page Title */}
        <h1 className="payment-title">Payment</h1>

        {/* Payment Content */}
        <div className="payment-content">
          <p className="payment-greeting">Dear Relation,</p>
          
          <p className="payment-text">
            Please be informed that SUHAIL Trading B.V. does not offer any type of online tools 
            to facilitate payment.<br />
            Our banking details are mentioned on the original invoice.<br />
            In case of any doubt or indications of illegitimate activities, immediately contact 
            SUHAIL Trading B.V.
          </p>

          <p className="payment-thanks">Thank you!</p>

          <p className="payment-company">SUHAIL Trading B.V.</p>
        </div>
      </Container>
    </div>
  );
};

export default Payment;
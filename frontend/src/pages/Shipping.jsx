import React from 'react';
import { Container } from 'react-bootstrap';
import './Shipping.css';

const Shipping = () => {
  return (
    <div className="shipping-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Shipping</span>
        </div>

        {/* Page Title */}
        <h1 className="shipping-title">Shipping</h1>

        {/* Shipping Content */}
        <div className="shipping-content">
          <p className="shipping-text">
            Suhail Cosmetics B.V. has an international network of business partners 
            which allows for same-day shipping of orders placed on the website.<br />
            Shipping costs are calculated based on the order volume.<br />
            Please indicate your preferred delivery method (Pick up / Shipped by Carrier).<br />
            The actual shipping costs will be visible on the invoice.
          </p>

          <div className="shipping-note">
            <p className="note-title">Please note:</p>
            <p className="note-text">
              The minimum order amount is € 250,00.<br />
              Orders under 250 EURO excluding VAT are not processed.
            </p>
          </div>

          <p className="shipping-contact">
            In case of any questions, please do not hesitate to contact us!
          </p>
        </div>
      </Container>
    </div>
  );
};

export default Shipping;
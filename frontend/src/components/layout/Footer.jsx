import React from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import './Footer.css';
import footerLogo from '../../assets/footer-logo.png'; // Save your logo as 'footer-logo.png' in assets folder

const Footer = () => {
  return (
    <footer className="main-footer">
      <Container>
        <Row className="footer-content">
          {/* Column 1 - Customer Service */}
          <Col md={3} sm={6} className="footer-col">
            <h3 className="footer-heading">Customer Service</h3>
            <ul className="footer-links">
              <li><a href="/shipping">Shipping</a></li>
              <li><a href="/payment">Payment</a></li>
              <li><a href="/account">Account</a></li>
            </ul>
          </Col>

          {/* Column 2 - General Information */}
          <Col md={3} sm={6} className="footer-col">
            <h3 className="footer-heading">General information</h3>
            <ul className="footer-links">
              <li><a href="/terms">Terms and Conditions</a></li>
              <li><a href="/disclaimer">Disclaimer</a></li>
              <li><a href="/privacy">Privacy & cookie policy</a></li>
            </ul>
          </Col>

          {/* Column 3 - About Us */}
          <Col md={3} sm={6} className="footer-col">
            <h3 className="footer-heading">About us</h3>
            <ul className="footer-links">
              <li><a href="/about">About us</a></li>
              <li><a href="/location">Location</a></li>
              <li><a href="/contact">Contact us</a></li>
            </ul>
          </Col>

          {/* Column 4 - Logo and Address */}
          <Col md={3} sm={6} className="footer-col">
            <div className="footer-logo">
              <img src={footerLogo} alt="Suhail Cosmetics" className="footer-logo-img" />
            </div>
            <div className="footer-address">
              <p>Willem Brocadesdreef 2</p>
              <p>2132 PV Hoofddorp</p>
              <p>The Netherlands</p>
              <p className="footer-phone">+31(0) 23 554 23 23</p>
              <p className="footer-note">*Visits on appointment only!</p>
            </div>
          </Col>
        </Row>

        {/* Copyright Bar */}
        <div className="footer-bottom">
          <p>&copy; {new Date().getFullYear()} Suhail Cosmetics. All rights reserved.</p>
        </div>
      </Container>
    </footer>
  );
};

export default Footer;
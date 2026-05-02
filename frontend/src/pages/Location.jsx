import React from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import './Location.css';

const Location = () => {
  return (
    <div className="location-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Location</span>
        </div>

        {/* Page Title */}
        <h1 className="location-title">Location</h1>

        {/* Location Content */}
        <div className="location-content">
          <Row>
            {/* Head Office Column */}
            <Col md={6} className="location-col">
              <div className="location-card">
                <h2 className="location-subtitle">Head Office:</h2>
                <div className="address-details">
                  <p>Willem Brocadesdreef 2</p>
                  <p>2132 PV Hoofddorp</p>
                  <p>The Netherlands</p>
                  <p className="phone-number">+31(0) 23 554 23 23</p>
                  <p className="appointment-note">*Visits on appointment only</p>
                </div>
              </div>
            </Col>

            {/* Postal Address Column */}
            <Col md={6} className="location-col">
              <div className="location-card">
                <h2 className="location-subtitle">Postal Address:</h2>
                <div className="address-details">
                  <p>PO Box 1340</p>
                  <p>2130 EK Hoofddorp</p>
                  <p>The Netherlands</p>
                </div>
              </div>
            </Col>
          </Row>

          {/* Optional Map Placeholder */}
          <div className="map-placeholder">
            <div className="map-container">
              <iframe
                title="Suhail Cosmetics Location"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2436.876176270116!2d4.698948376480772!3d52.31567927190118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c5e1a2c9a0c5e7%3A0x8b2a1c3d4e5f6a7b!2sWillem%20Brocadesdreef%202%2C%202132%20PV%20Hoofddorp%2C%20Netherlands!5e0!3m2!1sen!2snl!4v1700000000000!5m2!1sen!2snl"
                width="100%"
                height="400"
                style={{ border: 0 }}
                allowFullScreen=""
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </Container>
    </div>
  );
};

export default Location;
import React from 'react';
import { Container, Button } from 'react-bootstrap';
import { useParams, Link } from 'react-router-dom';
import './OrderConfirmation.css';

const OrderConfirmation = () => {
  const { orderNumber } = useParams();

  return (
    <div className="confirmation-page">
      <Container>
        <div className="confirmation-card">
          <div className="success-icon">✓</div>
          <h1>Order Confirmed!</h1>
          <p>Thank you for your purchase.</p>
          
          <div className="order-details">
            <p>Your order number is:</p>
            <h3>{orderNumber}</h3>
          </div>
          
          <p className="info-text">
            You will receive a confirmation email shortly.<br />
            Our team will process your order and contact you with payment details.
          </p>
          
          <div className="action-buttons">
            <Link to="/shop">
              <Button className="btn-continue">Continue Shopping</Button>
            </Link>
          </div>
        </div>
      </Container>
    </div>
  );
};

export default OrderConfirmation;
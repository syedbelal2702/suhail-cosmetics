import React, { useState, useEffect } from 'react';
import { Container, Row, Col, Form, Button } from 'react-bootstrap';
import { useNavigate } from 'react-router-dom';
import { useCart } from '../context/CartContext';
import { useAuth } from '../context/AuthContext';
import { Elements } from '@stripe/react-stripe-js';
import stripePromise from '../services/stripe';
import StripePayment from '../components/StripePayment';
import './Checkout.css';

const Checkout = () => {
  const navigate = useNavigate();
  const { cartItems, cartTotal, clearCart } = useCart();
  const { user, isAuthenticated } = useAuth();
  const [loading, setLoading] = useState(false);
  const [paymentError, setPaymentError] = useState(null);
  const [formData, setFormData] = useState({
    customer_name: '',
    customer_email: '',
    customer_phone: '',
    shipping_address: '',
    city: '',
    postal_code: '',
    country: '',
    notes: ''
  });

  const IMAGE_BASE = import.meta.env.VITE_IMAGE_URL || 'http://localhost:8000';

  useEffect(() => {
    // Auto-fill form if user is logged in
    if (isAuthenticated && user) {
      setFormData({
        ...formData,
        customer_name: user.name || '',
        customer_email: user.email || '',
        customer_phone: user.phone || '',
        shipping_address: user.address || '',
        city: user.city || '',
        postal_code: user.postal_code || '',
        country: user.country || '',
      });
    }
  }, [isAuthenticated, user]);

  if (cartItems.length === 0) {
    navigate('/cart');
    return null;
  }

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handlePaymentSuccess = (orderNumber) => {
    console.log('Payment success, order number:', orderNumber);
    clearCart();
    
    // Use setTimeout to avoid navigation during render
    setTimeout(() => {
      navigate(`/order-confirmation/${orderNumber}`);
    }, 100);
  };

  const handlePaymentError = (error) => {
    setPaymentError(error);
  };

  const orderData = {
    ...formData,
    items: cartItems.map(item => ({
      id: item.id,
      name: item.name,
      sku: item.sku,
      quantity: item.quantity,
      price: item.price
    })),
    subtotal: cartTotal,
    shipping_cost: 0,
    total: cartTotal
  };

  return (
    <div className="checkout-page">
      <Container>
        <h1 className="checkout-title">Checkout</h1>

        <Row>
          <Col lg={7}>
            <div className="checkout-form">
              <h3>Shipping Information</h3>
              
              <Form>
                <Row>
                  <Col md={6}>
                    <Form.Group className="mb-3">
                      <Form.Label>Full Name *</Form.Label>
                      <Form.Control
                        type="text"
                        name="customer_name"
                        required
                        value={formData.customer_name}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={6}>
                    <Form.Group className="mb-3">
                      <Form.Label>Email *</Form.Label>
                      <Form.Control
                        type="email"
                        name="customer_email"
                        required
                        value={formData.customer_email}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={6}>
                    <Form.Group className="mb-3">
                      <Form.Label>Phone *</Form.Label>
                      <Form.Control
                        type="tel"
                        name="customer_phone"
                        required
                        value={formData.customer_phone}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={12}>
                    <Form.Group className="mb-3">
                      <Form.Label>Shipping Address *</Form.Label>
                      <Form.Control
                        as="textarea"
                        rows={2}
                        name="shipping_address"
                        required
                        value={formData.shipping_address}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={4}>
                    <Form.Group className="mb-3">
                      <Form.Label>City *</Form.Label>
                      <Form.Control
                        type="text"
                        name="city"
                        required
                        value={formData.city}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={4}>
                    <Form.Group className="mb-3">
                      <Form.Label>Postal Code *</Form.Label>
                      <Form.Control
                        type="text"
                        name="postal_code"
                        required
                        value={formData.postal_code}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={4}>
                    <Form.Group className="mb-3">
                      <Form.Label>Country *</Form.Label>
                      <Form.Control
                        type="text"
                        name="country"
                        required
                        value={formData.country}
                        onChange={handleChange}
                      />
                    </Form.Group>
                  </Col>
                  <Col md={12}>
                    <Form.Group className="mb-3">
                      <Form.Label>Order Notes (Optional)</Form.Label>
                      <Form.Control
                        as="textarea"
                        rows={2}
                        name="notes"
                        value={formData.notes}
                        onChange={handleChange}
                        placeholder="Special instructions for delivery"
                      />
                    </Form.Group>
                  </Col>
                </Row>
              </Form>
            </div>
          </Col>

          <Col lg={5}>
            <div className="order-summary">
              <h3>Order Summary</h3>
              {cartItems.map((item) => (
                <div key={item.id} className="summary-item">
                  <img 
                    src={item.image ? `${IMAGE_BASE}/${item.image}` : 'https://via.placeholder.com/60x60/f9f9f9/666666?text=No+Image'} 
                    alt={item.name}
                  />
                  <div className="summary-item-details">
                    <h6>{item.name}</h6>
                    <p>SKU: {item.sku}</p>
                    <p>Quantity: {item.quantity}</p>
                  </div>
                  <div className="summary-item-price">
                    €{(item.price * item.quantity).toFixed(2)}
                  </div>
                </div>
              ))}
              
              <div className="summary-totals">
                <div className="summary-row">
                  <span>Subtotal:</span>
                  <span>€{cartTotal.toFixed(2)}</span>
                </div>
                <div className="summary-row">
                  <span>Shipping:</span>
                  <span>Free</span>
                </div>
                <div className="summary-row total">
                  <span>Total:</span>
                  <span>€{cartTotal.toFixed(2)}</span>
                </div>
              </div>
              
              <h4 className="payment-title mt-4">Payment Details</h4>
              
              {paymentError && (
                <div className="alert alert-danger">{paymentError}</div>
              )}
              
              <Elements stripe={stripePromise}>
                <StripePayment 
                  amount={cartTotal}
                  orderData={orderData}
                  onSuccess={handlePaymentSuccess}
                  onError={handlePaymentError}
                />
              </Elements>
            </div>
          </Col>
        </Row>
      </Container>
    </div>
  );
};

export default Checkout;
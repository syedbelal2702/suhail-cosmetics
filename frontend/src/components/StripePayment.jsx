import React, { useState } from 'react';
import { CardElement, useStripe, useElements } from '@stripe/react-stripe-js';
import { Button, Alert, Spinner } from 'react-bootstrap';
import './StripePayment.css';

const StripePayment = ({ amount, onSuccess, onError, orderData }) => {
  const stripe = useStripe();
  const elements = useElements();
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

  const handleSubmit = async (event) => {
    event.preventDefault();
    setLoading(true);
    setError(null);

    if (!stripe || !elements) {
      setError('Stripe not loaded yet');
      setLoading(false);
      return;
    }

    try {
      console.log('Creating payment intent...');
      
      // Create payment intent on backend - NO AUTH HEADER
      const response = await fetch(`${API_BASE}/create-payment-intent`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          amount: amount,
          order_data: orderData
        })
      });

      const data = await response.json();
      console.log('Payment intent response:', data);
      
      const { clientSecret } = data;

      // Confirm payment with Stripe
      const { error: stripeError, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
          card: elements.getElement(CardElement),
        }
      });

      if (stripeError) {
        console.error('Stripe error:', stripeError);
        setError(stripeError.message);
        onError && onError(stripeError.message);
        setLoading(false);
      } else if (paymentIntent.status === 'succeeded') {
        console.log('Payment succeeded!');
        
        // Confirm payment on backend - NO AUTH HEADER
        const confirmResponse = await fetch(`${API_BASE}/confirm-payment`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            payment_intent_id: paymentIntent.id
          })
        });

        const result = await confirmResponse.json();
        console.log('Backend confirmation:', result);
        
        if (result.success) {
          setTimeout(() => {
            onSuccess && onSuccess(result.order_number);
          }, 100);
        } else {
          setError('Payment verification failed');
          onError && onError('Payment verification failed');
          setLoading(false);
        }
      }
    } catch (err) {
      console.error('Payment error:', err);
      setError('An error occurred. Please try again.');
      onError && onError('An error occurred');
      setLoading(false);
    }
  };

  const cardElementOptions = {
    style: {
      base: {
        fontSize: '16px',
        color: '#424770',
        fontFamily: '"Inter", sans-serif',
        '::placeholder': {
          color: '#aab7c4',
        },
      },
      invalid: {
        color: '#9e2146',
      },
    },
  };

  return (
    <form onSubmit={handleSubmit} className="stripe-form">
      <div className="stripe-card-element">
        <CardElement options={cardElementOptions} />
      </div>
      
      {error && <Alert variant="danger" className="mt-3">{error}</Alert>}
      
      <Button 
        type="submit" 
        className="btn-pay w-100 mt-3"
        disabled={!stripe || loading}
      >
        {loading ? <Spinner animation="border" size="sm" /> : `Pay €${amount.toFixed(2)}`}
      </Button>
      
      <div className="stripe-security">
        <i className="fas fa-lock"></i> Secure payment by Stripe
      </div>
    </form>
  );
};

export default StripePayment;
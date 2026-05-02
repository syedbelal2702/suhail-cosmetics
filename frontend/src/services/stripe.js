import { loadStripe } from '@stripe/stripe-js';

// Replace with your actual Stripe publishable key
const stripePromise = loadStripe('pk_test_51TJdpDRppswx5fw1ACvbnYN5Q1jE2UoUnT2IPluo0x1AES0ZZcxdWMiCWmO8HggmRoFn9dW2WrwUDk50CaPmcABK00lv0wOn71');

export default stripePromise;
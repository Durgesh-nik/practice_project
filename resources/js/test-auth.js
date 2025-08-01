// Test script to debug authentication token
const token = localStorage.getItem('access_token');
console.log('Raw token from localStorage:', token);
console.log('Token type:', typeof token);
console.log('Token length:', token ? token.length : 0);

// Test the token format
if (token) {
    console.log('Token starts with "Bearer":', token.startsWith('Bearer '));
    console.log('Token contains spaces:', token.includes(' '));
    
    // If token doesn't start with Bearer, add it
    const formattedToken = token.startsWith('Bearer ') ? token : `Bearer ${token}`;
    console.log('Formatted token:', formattedToken);
    
    // Test API call to verify token
    fetch('/api/user', {
        headers: {
            'Authorization': formattedToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        console.log('API Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('API Response data:', data);
    })
    .catch(error => {
        console.error('API Error:', error);
    });
} else {
    console.log('No token found in localStorage');
} 
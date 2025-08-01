// Token validation script
const token = localStorage.getItem('access_token');

console.log('=== TOKEN VALIDATION ===');
console.log('Raw token:', token);
console.log('Token type:', typeof token);
console.log('Token length:', token ? token.length : 0);

if (token) {
    // Check if token is a valid JWT format (3 parts separated by dots)
    const parts = token.split('.');
    console.log('Token parts:', parts.length);
    
    if (parts.length === 3) {
        console.log('✅ Token appears to be in JWT format');
        
        // Try to decode the header and payload (without verification)
        try {
            const header = JSON.parse(atob(parts[0]));
            const payload = JSON.parse(atob(parts[1]));
            
            console.log('Token header:', header);
            console.log('Token payload:', payload);
            
            // Check if token is expired
            if (payload.exp) {
                const now = Math.floor(Date.now() / 1000);
                const isExpired = payload.exp < now;
                console.log('Token expiration:', new Date(payload.exp * 1000));
                console.log('Token expired:', isExpired);
            }
        } catch (error) {
            console.log('❌ Could not decode token parts:', error.message);
        }
    } else {
        console.log('❌ Token does not appear to be in JWT format');
    }
    
    // Test API call
    console.log('\n=== TESTING API CALL ===');
    fetch('/api/test-auth', {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        console.log('API Response status:', response.status);
        console.log('API Response headers:', Object.fromEntries(response.headers.entries()));
        return response.json();
    })
    .then(data => {
        console.log('API Response data:', data);
    })
    .catch(error => {
        console.error('API Error:', error);
    });
} else {
    console.log('❌ No token found in localStorage');
}

// Test broadcasting auth endpoint
console.log('\n=== TESTING BROADCASTING AUTH ===');
if (token) {
    fetch('/broadcasting/auth', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            channel_name: 'App.Models.User.1',
            socket_id: 'test-socket-id-' + Date.now()
        })
    })
    .then(response => {
        console.log('Broadcasting auth status:', response.status);
        console.log('Broadcasting auth headers:', Object.fromEntries(response.headers.entries()));
        return response.json();
    })
    .then(data => {
        console.log('Broadcasting auth response:', data);
    })
    .catch(error => {
        console.error('Broadcasting auth error:', error);
    });
} 
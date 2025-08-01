// Simple test script to debug authentication
console.log('=== STARTING SIMPLE TEST ===');

// 1. Check if token exists
const token = localStorage.getItem('access_token');
console.log('1. Token check:');
console.log('   - Token exists:', !!token);
console.log('   - Token value:', token);
console.log('   - Token length:', token ? token.length : 0);

if (!token) {
    console.log('❌ No token found - please login first');
} else {
    // 2. Test basic API call
    console.log('\n2. Testing basic API call...');
    fetch('/api/test-auth', {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        console.log('   - Response status:', response.status);
        console.log('   - Response ok:', response.ok);
        return response.json();
    })
    .then(data => {
        console.log('   - Response data:', data);
        console.log('   ✅ API call successful');
        
        // If API call is successful, test broadcasting with the user ID
        if (data.data && data.data.id) {
            testBroadcastingAuth(data.data.id);
        }
    })
    .catch(error => {
        console.log('   ❌ API call failed:', error.message);
    });
}

// 3. Test broadcasting auth with user ID
function testBroadcastingAuth(userId) {
    console.log('\n3. Testing broadcasting auth...');
    console.log('   - Using user ID:', userId);
    
    // Test with private-user-channel (should work for any authenticated user)
    fetch('/api/broadcasting/auth', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            channel_name: 'private-user-channel',
            socket_id: 'test-socket-' + Date.now()
        })
    })
    .then(response => {
        console.log('   - Broadcasting auth status:', response.status);
        console.log('   - Broadcasting auth ok:', response.ok);
        return response.json();
    })
    .then(data => {
        console.log('   - Broadcasting auth data:', data);
        console.log('   ✅ Broadcasting auth successful');
        
        // If broadcasting auth is successful, test the broadcast event
        testBroadcastEvent();
    })
    .catch(error => {
        console.log('   ❌ Broadcasting auth failed:', error.message);
    });
}

// 4. Test broadcast event
function testBroadcastEvent() {
    console.log('\n4. Testing broadcast event...');
    
    fetch('/api/test-broadcast', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        console.log('   - Broadcast event status:', response.status);
        console.log('   - Broadcast event ok:', response.ok);
        return response.json();
    })
    .then(data => {
        console.log('   - Broadcast event data:', data);
        console.log('   ✅ Broadcast event successful');
    })
    .catch(error => {
        console.log('   ❌ Broadcast event failed:', error.message);
    });
}

console.log('\n=== TEST COMPLETE ===');
console.log('Check the console above for results...'); 
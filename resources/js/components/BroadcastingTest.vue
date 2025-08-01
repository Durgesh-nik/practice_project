<template>
  <div class="broadcasting-test">
    <h3>Broadcasting Authentication Test</h3>
    
    <div class="test-section">
      <h4>Token Status</h4>
      <p>Token exists: {{ tokenExists ? 'Yes' : 'No' }}</p>
      <p>Token length: {{ tokenLength }}</p>
      <p>Token preview: {{ tokenPreview }}</p>
    </div>

    <div class="test-section">
      <h4>API Test</h4>
      <button @click="testApiAuth" :disabled="testing">Test API Authentication</button>
      <div v-if="apiResult">
        <pre>{{ JSON.stringify(apiResult, null, 2) }}</pre>
      </div>
    </div>

    <div class="test-section">
      <h4>Echo Connection</h4>
      <button @click="testEchoConnection" :disabled="testingEcho">Test Echo Connection</button>
      <div v-if="echoResult">
        <pre>{{ JSON.stringify(echoResult, null, 2) }}</pre>
      </div>
    </div>

    <div class="test-section">
      <h4>Broadcasting Auth Test</h4>
      <button @click="testBroadcastingAuth" :disabled="testingBroadcast">Test Broadcasting Auth</button>
      <div v-if="broadcastResult">
        <pre>{{ JSON.stringify(broadcastResult, null, 2) }}</pre>
      </div>
    </div>
  </div>
</template>

<script>
import echoinstance from '../echo.js'

export default {
  name: 'BroadcastingTest',
  data() {
    return {
      token: localStorage.getItem('access_token'),
      testing: false,
      testingEcho: false,
      testingBroadcast: false,
      apiResult: null,
      echoResult: null,
      broadcastResult: null
    }
  },
  computed: {
    tokenExists() {
      return this.token && this.token !== 'null' && this.token !== 'undefined'
    },
    tokenLength() {
      return this.token ? this.token.length : 0
    },
    tokenPreview() {
      if (!this.token) return 'No token'
      return this.token.substring(0, 20) + '...'
    }
  },
  methods: {
    async testApiAuth() {
      this.testing = true
      this.apiResult = null
      
      try {
        const response = await fetch('/api/test-auth', {
          headers: {
            'Authorization': `Bearer ${this.token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
          }
        })
        
        this.apiResult = {
          status: response.status,
          statusText: response.statusText,
          data: await response.json()
        }
      } catch (error) {
        this.apiResult = {
          error: error.message
        }
      } finally {
        this.testing = false
      }
    },

    async testEchoConnection() {
      this.testingEcho = true
      this.echoResult = null
      
      try {
        // Test if Echo is properly configured
        this.echoResult = {
          echoConfigured: !!echoinstance,
          broadcaster: echoinstance.options.broadcaster,
          authHeaders: echoinstance.options.auth.headers,
          key: echoinstance.options.key,
          wsHost: echoinstance.options.wsHost,
          authEndpoint: echoinstance.options.authEndpoint
        }
      } catch (error) {
        this.echoResult = {
          error: error.message
        }
      } finally {
        this.testingEcho = false
      }
    },

    async testBroadcastingAuth() {
      this.testingBroadcast = true
      this.broadcastResult = null
      
      try {
        const response = await fetch('/api/broadcasting/auth', {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${this.token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            channel_name: 'App.Models.User.1',
            socket_id: 'test-socket-id'
          })
        })
        
        this.broadcastResult = {
          status: response.status,
          statusText: response.statusText,
          data: await response.json()
        }
      } catch (error) {
        this.broadcastResult = {
          error: error.message
        }
      } finally {
        this.testingBroadcast = false
      }
    }
  }
}
</script>

<style scoped>
.broadcasting-test {
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  margin: 20px 0;
}

.test-section {
  margin-bottom: 20px;
  padding: 15px;
  background: #f9f9f9;
  border-radius: 5px;
}

button {
  padding: 8px 16px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:disabled {
  background: #ccc;
  cursor: not-allowed;
}

pre {
  background: #f4f4f4;
  padding: 10px;
  border-radius: 4px;
  overflow-x: auto;
}
</style> 
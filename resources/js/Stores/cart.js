import { defineStore } from 'pinia'
import axios from 'axios'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    total: 0,
    subtotal: 0,
    itemsCount: 0,
    loading: false,
    error: null
  }),

  getters: {
    isEmpty: (state) => state.items.length === 0,
    getItemById: (state) => (productId) => {
      return state.items.find(item => item.product_id === productId)
    },
    calculatedSubtotal: (state) => {
      return state.items.reduce((total, item) => total + (item.subtotal || 0), 0)
    },
    calculatedTotal: (state) => {
      return state.items.reduce((total, item) => total + (item.subtotal || 0), 0)
    },
    calculatedItemsCount: (state) => {
      return state.items.length // Number of unique products
    }
  },

  actions: {
    async fetchCart() {
      this.loading = true
      this.error = null
      try {
        const response = await axios.get('/api/cart')
        this.items = response.data.items || []
        this.total = response.data.total || 0
        this.subtotal = response.data.subtotal || 0
        this.itemsCount = response.data.items_count || 0
      } catch (error) {
        this.error = error.response?.data?.message || 'Error fetching cart'
      } finally {
        this.loading = false
      }
    },

    async addToCart(productId, quantity = 1) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.post('/api/cart/add', {
          product_id: productId,
          quantity: quantity
        })

        if (response.data.success) {
          this.items = response.data.cart.items || []
          this.total = response.data.cart.total || 0
          this.subtotal = response.data.cart.subtotal || 0
          this.itemsCount = response.data.items_count || 0
          return { success: true, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error adding to cart'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    async updateQuantity(itemId, quantity) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.put(`/api/cart/update/${itemId}`, {
          quantity: quantity
        })

        if (response.data.success) {
          this.items = response.data.cart.items || []
          this.total = response.data.cart.total || 0
          this.subtotal = response.data.cart.subtotal || 0
          this.itemsCount = response.data.items_count || 0
          return { success: true, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error updating quantity'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    async removeFromCart(itemId) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.delete(`/api/cart/remove/${itemId}`)

        if (response.data.success) {
          this.items = response.data.cart.items || []
          this.total = response.data.cart.total || 0
          this.subtotal = response.data.cart.subtotal || 0
          this.itemsCount = response.data.items_count || 0
          return { success: true, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error removing from cart'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    async clearCart() {
      this.loading = true
      this.error = null
      try {
        const response = await axios.delete('/api/cart/clear')

        if (response.data.success) {
          this.items = response.data.items || []
          this.total = response.data.total || 0
          this.subtotal = response.data.cart.subtotal || 0
          this.itemsCount = response.data.items_count || 0
          return { success: true, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error clearing cart'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    async completeOrder({ name, phone, address }) {
      this.loading = true;
      this.error = null;
      try {
        // Prepare products array for the order
        const products = this.items.map(item => ({
          id: item.product_id,
          name: item.name,
          quantity: item.quantity,
          price: item.price,
        }));
        const subtotal = this.subtotal || this.calculatedSubtotal || 0;
        const total = subtotal;
        const status = 'pending';
        const response = await axios.post('/admin/orders/store', {
          name,
          phone,
          address,
          products,
          total,
          status,
        });
        // On success, clear the cart
        if (response.data.message === 'Order saved successfully') {
          await this.clearCart();
        }
        return { success: true, message: response.data.message };
      } catch (error) {
        this.error = error.response?.data?.message || 'Error completing order';
        return { success: false, message: this.error };
      } finally {
        this.loading = false;
      }
    },

    clearError() {
      this.error = null
    }
  }
})

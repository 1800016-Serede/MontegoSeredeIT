import { 
    collection, 
    query, 
    onSnapshot, 
    addDoc, 
    updateDoc, 
    deleteDoc, 
    doc,
    serverTimestamp 
} from "https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore.js";
import { db } from "./firebase-config.js"; // Your Firebase config

/**
 * Montego Foods Firebase Sync Helper
 * Integrates Firestore real-time data with Laravel backend MySQL sync
 */

// ============================================================================
// MEAL SYNC UTILITIES
// ============================================================================

/**
 * Listen to meals collection with sync to MySQL backend
 */
export function setupMealSyncListener() {
    const mealsQuery = query(collection(db, "montego_meals"));
    
    return onSnapshot(mealsQuery, async (snapshot) => {
        snapshot.docChanges().forEach(async (change) => {
            const mealData = change.doc.data();
            const firebaseId = change.doc.id;
            
            // Determine action type
            if (change.type === "added" || change.type === "modified") {
                // Sync to MySQL via Laravel API
                await syncMealToBackend(mealData, firebaseId);
            } else if (change.type === "removed") {
                // Optionally handle deletion
                console.log("Meal deleted:", firebaseId);
            }
        });
    });
}

/**
 * Sync individual meal to Laravel backend
 */
async function syncMealToBackend(mealData, firebaseId) {
    try {
        const response = await fetch("/api/montego/meals", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({
                ...mealData,
                firebase_id: firebaseId,
            }),
        });

        if (response.ok) {
            console.log("✓ Meal synced to backend:", firebaseId);
        } else {
            console.error("✗ Failed to sync meal:", response.status);
        }
    } catch (error) {
        console.error("Error syncing meal:", error);
    }
}

// ============================================================================
// ORDER SYNC UTILITIES
// ============================================================================

/**
 * Listen to orders collection with sync to MySQL backend
 */
export function setupOrderSyncListener() {
    const ordersQuery = query(collection(db, "montego_orders"));
    
    return onSnapshot(ordersQuery, async (snapshot) => {
        snapshot.docChanges().forEach(async (change) => {
            const orderData = change.doc.data();
            const firebaseId = change.doc.id;
            
            if (change.type === "added" || change.type === "modified") {
                await syncOrderToBackend(orderData, firebaseId);
            }
        });
    });
}

/**
 * Sync individual order to Laravel backend
 */
async function syncOrderToBackend(orderData, firebaseId) {
    try {
        const response = await fetch("/api/montego/orders", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({
                ...orderData,
                firebase_id: firebaseId,
            }),
        });

        if (response.ok) {
            console.log("✓ Order synced to backend:", firebaseId);
        } else {
            console.error("✗ Failed to sync order:", response.status);
        }
    } catch (error) {
        console.error("Error syncing order:", error);
    }
}

// ============================================================================
// CREATE/UPDATE OPERATIONS (From Admin Panel)
// ============================================================================

/**
 * Create or update meal in Firestore
 */
export async function saveMeal(mealData, docId = null) {
    try {
        const mealsRef = collection(db, "montego_meals");
        
        let result;
        if (docId) {
            // Update existing
            const mealDocRef = doc(db, "montego_meals", docId);
            await updateDoc(mealDocRef, {
                ...mealData,
                updatedAt: serverTimestamp(),
            });
            result = { id: docId };
        } else {
            // Create new
            result = await addDoc(mealsRef, {
                ...mealData,
                createdAt: serverTimestamp(),
                updatedAt: serverTimestamp(),
            });
        }
        
        // Sync to backend will happen automatically via listener
        return result;
    } catch (error) {
        console.error("Error saving meal:", error);
        throw error;
    }
}

/**
 * Create or update order in Firestore
 */
export async function saveOrder(orderData, docId = null) {
    try {
        const ordersRef = collection(db, "montego_orders");
        
        let result;
        if (docId) {
            // Update existing
            const orderDocRef = doc(db, "montego_orders", docId);
            await updateDoc(orderDocRef, {
                ...orderData,
                updatedAt: serverTimestamp(),
            });
            result = { id: docId };
        } else {
            // Create new
            result = await addDoc(ordersRef, {
                ...orderData,
                createdAt: serverTimestamp(),
                updatedAt: serverTimestamp(),
            });
        }
        
        // Sync to backend will happen automatically via listener
        return result;
    } catch (error) {
        console.error("Error saving order:", error);
        throw error;
    }
}

/**
 * Delete meal from Firestore
 */
export async function deleteMeal(docId) {
    try {
        const mealDocRef = doc(db, "montego_meals", docId);
        await deleteDoc(mealDocRef);
        return true;
    } catch (error) {
        console.error("Error deleting meal:", error);
        throw error;
    }
}

// ============================================================================
// INITIALIZATION
// ============================================================================

/**
 * Initialize all sync listeners on page load
 */
export function initializeMontegSync() {
    console.log("Initializing Montego Foods sync...");
    
    const mealUnsubscribe = setupMealSyncListener();
    const orderUnsubscribe = setupOrderSyncListener();
    
    // Return unsubscribe functions for cleanup
    return {
        unsubscribeMeals: mealUnsubscribe,
        unsubscribeOrders: orderUnsubscribe,
    };
}

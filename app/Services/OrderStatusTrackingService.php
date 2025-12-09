<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderStatusTrackingService
{
    /**
     * Valid order statuses
     */
    const VALID_STATUSES = ['pending', 'processing', 'completed', 'cancelled'];

    /**
     * Update order status and create history record
     */
    public function updateOrderStatus($orderId, $newStatus, $notes = null, $userId = null)
    {
        try {
            $order = Order::findOrFail($orderId);
            $oldStatus = $order->status;

            // Validate new status
            if (!in_array($newStatus, self::VALID_STATUSES)) {
                throw new \InvalidArgumentException("Invalid order status: {$newStatus}");
            }

            // Check if status change is valid
            if (!$this->isValidStatusTransition($oldStatus, $newStatus)) {
                throw new \InvalidArgumentException("Invalid status transition from {$oldStatus} to {$newStatus}");
            }

            // Update order status
            $order->update([
                'status' => $newStatus,
                'notes' => $notes
            ]);

            // Create status history record
            $this->createStatusHistory($orderId, $oldStatus, $newStatus, $notes, $userId);

            // Send notifications based on status
            $this->sendStatusNotifications($order, $newStatus);

            return [
                'success' => true,
                'message' => "Order status updated to {$newStatus} successfully"
            ];

        } catch (\Exception $e) {
            Log::error('Order status update failed: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'new_status' => $newStatus,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Create order status history record
     */
    protected function createStatusHistory($orderId, $oldStatus, $newStatus, $notes, $userId = null)
    {
        OrderStatusHistory::create([
            'order_id' => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId ?: Auth::id(),
            'notes' => $notes,
            'changed_at' => now()
        ]);
    }

    /**
     * Check if status transition is valid
     */
    protected function isValidStatusTransition($from, $to)
    {
        // Define valid status transitions
        $transitions = [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['completed', 'cancelled'],
            'completed' => [], // No transitions from completed
            'cancelled' => [] // No transitions from cancelled
        ];

        return in_array($to, $transitions[$from] ?? []);
    }

    /**
     * Send notifications based on order status
     */
    protected function sendStatusNotifications($order, $newStatus)
    {
        try {
            switch ($newStatus) {
                case 'processing':
                    $this->sendOrderProcessingNotification($order);
                    break;
                case 'completed':
                    $this->sendOrderCompletedNotification($order);
                    break;
                case 'cancelled':
                    $this->sendOrderCancelledNotification($order);
                    break;
            }
        } catch (\Exception $e) {
            Log::error('Order notification failed: ' . $e->getMessage());
        }
    }

    /**
     * Get order status history
     */
    public function getOrderHistory($orderId)
    {
        return OrderStatusHistory::with('changedBy:id,name')
            ->where('order_id', $orderId)
            ->orderBy('changed_at', 'desc')
            ->get();
    }

    /**
     * Get order statistics
     */
    public function getOrderStatistics($dateFrom = null, $dateTo = null)
    {
        $query = Order::query();

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $stats = [
            'total' => $query->count(),
            'pending' => $query->clone()->where('status', 'pending')->count(),
            'processing' => $query->clone()->where('status', 'processing')->count(),
            'completed' => $query->clone()->where('status', 'completed')->count(),
            'cancelled' => $query->clone()->where('status', 'cancelled')->count(),
            'revenue' => $query->clone()->where('payment_status', 'paid')->sum('total'),
            'average_order_value' => $query->clone()->where('payment_status', 'paid')->avg('total')
        ];

        return $stats;
    }

    /**
     * Send order processing notification (placeholder - would integrate with mail service)
     */
    protected function sendOrderProcessingNotification($order)
    {
        // In a real implementation, you would send an email here
        Log::info("Order {$order->id} is now being processed", ['order' => $order->toArray()]);
    }

    /**
     * Send order completed notification (placeholder - would integrate with mail service)
     */
    protected function sendOrderCompletedNotification($order)
    {
        // In a real implementation, you would send an email here
        Log::info("Order {$order->id} has been completed", ['order' => $order->toArray()]);
    }

    /**
     * Send order cancelled notification (placeholder - would integrate with mail service)
     */
    protected function sendOrderCancelledNotification($order)
    {
        // In a real implementation, you would send an email here
        Log::info("Order {$order->id} has been cancelled", ['order' => $order->toArray()]);
    }

    /**
     * Get order tracking information for customers
     */
    public function getOrderTrackingInfo($order)
    {
        return [
            'order_number' => $order->order_number,
            'current_status' => $order->status,
            'status_label' => $this->getStatusLabel($order->status),
            'status_description' => $this->getStatusDescription($order->status),
            'estimated_delivery' => $this->getEstimatedDelivery($order),
            'history' => $this->getOrderHistory($order->id)->map(function ($history) {
                return [
                    'status' => $history->new_status,
                    'status_label' => $this->getStatusLabel($history->new_status),
                    'changed_at' => $history->changed_at,
                    'notes' => $history->notes
                ];
            })
        ];
    }

    /**
     * Get human-readable status label
     */
    protected function getStatusLabel($status)
    {
        return match($status) {
            'pending' => 'Order Placed',
            'processing' => 'Being Prepared',
            'completed' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst($status)
        };
    }

    /**
     * Get status description
     */
    protected function getStatusDescription($status)
    {
        return match($status) {
            'pending' => 'We have received your order and are processing it.',
            'processing' => 'Your order is being prepared and will be shipped soon.',
            'completed' => 'Your order has been delivered successfully.',
            'cancelled' => 'This order has been cancelled.',
            default => 'Order status updated.'
        };
    }

    /**
     * Calculate estimated delivery date
     */
    protected function getEstimatedDelivery($order)
    {
        // Simple logic - in real implementation, this would be more sophisticated
        $createdDate = $order->created_at;
        
        return match($order->status) {
            'pending' => $createdDate->addDays(3)->format('Y-m-d'),
            'processing' => $createdDate->addDays(2)->format('Y-m-d'),
            'completed' => $order->updated_at->format('Y-m-d'),
            default => null
        };
    }
}

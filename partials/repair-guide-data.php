<?php
// Shared content for the workflow pages and the guide index.
$repairGuides = [
  'book-in' => [
    'label'=>'Book in', 'title'=>'Book in a repair', 'group'=>'Repair workflow',
    'intro'=>'Create an order for the customer and record what needs doing to each item.',
    'video'=>[
      'source'=>'/assets/videos/repairpos-walkthrough.mp4',
      'poster'=>'/assets/images/repairpos-walkthrough.webp',
      'label'=>'Booking a repair and saving a quote in RepairPOS',
    ],
    'steps'=>[
      ['title'=>'Open Create Sale and choose Store Order', 'text'=>'Open Create Sale and choose Store Order. Check the staff name and order number. Select Quote or Urgent if needed.'],
      ['title'=>'Search for the customer', 'text'=>'Choose Search Customer. Search by name, email or phone, check the details and choose Add.'],
      ['title'=>'Add a new customer if needed', 'text'=>'If the customer isn’t listed, choose New Customer. Enter their name, mobile and email, check notification preferences, then choose Add customer.'],
      ['title'=>'Set the finish date and notes', 'text'=>'Choose Finish Date and enter the agreed date and time. Store Orders need this before saving or payment. Add notes for the whole order here.'],
      ['title'=>'Add each physical item', 'text'=>'Choose Add New Item. Record the colour, brand, type and condition, and add before photos. Choose Add item and repeat for each item left with you.'],
      ['title'=>'Add the repair services', 'text'=>'Choose Add Services or Parts on the item. Find the agreed service and choose Add.'],
      ['title'=>'Add the parts and materials', 'text'=>'Use Add Services or Parts to find the part. Check stock and price, then add it to the item being repaired.'],
      ['title'=>'Check workers, quantities and prices', 'text'=>'Assign a worker and add instructions to each service. Check quantities, prices, the total and any discount.'],
      ['title'=>'Choose the quote and payment option', 'text'=>'Choose Create Quote for an estimate or Take Payment to continue. Take the full amount, a deposit or a custom amount. For payment later, choose No Payment, then Create Ticket.'],
      ['title'=>'Save the order and provide the ticket', 'text'=>'Finish the payment or No Payment steps. When the order is confirmed, check its number and use Print Docket for the ticket. Choose any receipt or email options needed.']
    ],
    'example'=>'Alex leaves a pair of heels for a $70 sole replacement and a bag for a $40 handle repair. Both items belong to order 10421, with a total of $110.',
    'note'=>'Keep one record for each physical item. The customer order groups the items; it does not replace their individual repair records.',
    'related'=>['quotes-and-payments','complete-repairs','customer-management']
  ],
  'quotes-and-payments' => [
    'label'=>'Quotes and payments', 'title'=>'Quotes, deposits and payments', 'group'=>'Repair workflow',
    'intro'=>'Create a repair quote without taking payment, enter the price and email it to the customer.',
    'video'=>[
      'source'=>'/assets/videos/repairpos-quote-walkthrough.mp4',
      'poster'=>'/assets/images/repairpos-quote-walkthrough.webp',
      'label'=>'Creating, pricing and previewing a repair quote email in RepairPOS',
    ],
    'steps'=>[
      ['title'=>'Create a quote without taking payment', 'text'=>'In Create Sale, select Store Order and turn on Quote. Choose the customer, set a finish date and add the item, repair service and any job notes. Select Create Quote to save the order without taking payment.'],
      ['title'=>'Find the saved quote', 'text'=>'Open Quotes from the top menu. In Quote Management, find the customer’s quote and select the pencil icon to open it.'],
      ['title'=>'Enter the quote amount', 'text'=>'Enter the price on the repair service line and check the Total and Outstanding amounts. To save the price for later, choose Update.'],
      ['title'=>'Email the quote to the customer', 'text'=>'Choose Send Quote to open the Email Quote preview. Check the customer’s email address, the message and the balance. Select Send Quote in the preview when you’re ready to email it.']
    ],
    'example'=>'The repair total is $110. A $30 deposit leaves $80 outstanding. The balance can be paid when the customer collects.',
    'note'=>'A recorded payment and a completed repair are separate things. Taking a deposit does not mark the item’s repair work complete.',
    'extra'=>[
      ['id'=>'deposits-and-payments','title'=>'Take a deposit or payment','text'=>'Choose Take Payment on a new order or Update Payment on a saved order. Select Full Payment, 50% Deposit or a custom amount, then choose cash, card or another available payment method. For card payments, follow the instructions for your connected terminal. Check that the payment is recorded and the remaining balance is correct.'],
      ['id'=>'receipts-and-refunds','title'=>'Receipts and refunds','text'=>'Use the order’s Receipt or Invoice controls to provide a copy. For a refund, open the saved order and use Refund; review the amount and payment method before confirming. Cancelling a repair and refunding a payment are different actions.']
    ],
    'related'=>['book-in','collection-and-finalisation','customer-updates']
  ],
  'repair-photos' => [
    'label'=>'Repair photos', 'title'=>'Add repair photos', 'group'=>'Repair workflow',
    'intro'=>'Photograph the item when it arrives and after the repair.',
    'video'=>[
      'source'=>'/assets/videos/repairpos-repair-photos.mp4',
      'poster'=>'/assets/images/repairpos-repair-photos.webp',
      'label'=>'Adding before and after photos to a repair item in RepairPOS',
    ],
    'steps'=>[
      ['title'=>'Select the correct item', 'text'=>'Open the order’s Photos tab and find the item. Each item has its own photo gallery.'],
      ['title'=>'Record the arrival condition', 'text'=>'Use the dashed upload tile in Before to add photos of the item and the repair area. Note any existing wear or damage.'],
      ['title'=>'Record the finished work', 'text'=>'Use the upload tile in After for the same item. Show the repaired area so you can compare it with the before photos.'],
      ['title'=>'Review the saved photos', 'text'=>'Check the photos are saved against the right item, in the before or after gallery as intended.']
    ],
    'example'=>'The heels’ worn soles and their repaired finish stay with the heels. The bag has its own record and photos.',
    'note'=>'The preview uses illustrative repair photographs. In the app, keep each item’s actual photos and condition notes together.',
    'related'=>['book-in','complete-repairs']
  ],
  'complete-repairs' => [
    'label'=>'Complete repairs and track items', 'title'=>'Complete repairs for collection', 'group'=>'Repair workflow',
    'intro'=>'Mark the whole order ready for collection, or track and complete individual items as they move through different departments.',
    'sections'=>[
      [
        'id'=>'instructions',
        'title'=>'Complete the whole order',
        'video'=>[
          'source'=>'/assets/videos/repairpos-complete-repairs.mp4',
          'poster'=>'/assets/images/repairpos-complete-repairs.webp',
          'label'=>'Marking a whole repair order ready for collection in RepairPOS',
        ],
        'steps'=>[
          ['title'=>'Open Update Status', 'text'=>'Open the order and check that the work is finished on every item. Choose Update Status at the top of the order.'],
          ['title'=>'Mark the order ready for collection', 'text'=>'Select Complete / Ready for collection and choose the storage location for the finished items.'],
          ['title'=>'Choose customer notifications', 'text'=>'Select email, SMS or both if those options are available and you want to notify the customer.'],
          ['title'=>'Update the order', 'text'=>'Select Update Order and check that the order status shows Complete.']
        ],
      ],
      [
        'id'=>'individual-items',
        'title'=>'Track and complete individual items',
        'text'=>'Use item-level controls when items on the same order go to different departments, are assigned to different workers or finish at different times.',
        'video'=>[
          'id'=>'individual-items-video',
          'source'=>'/assets/videos/repairpos-individual-items.mp4',
          'poster'=>'/assets/images/repairpos-individual-items.webp',
          'label'=>'Tracking and completing one item on a repair order in RepairPOS',
        ],
        'steps'=>[
          ['title'=>'Find the item and assign its worker', 'text'=>'Find the item on the customer’s order and choose the worker on its service line. In Job Flow, you can scan the item QR to find the item.'],
          ['title'=>'Change the item’s status', 'text'=>'Open the status on that item’s row, select Complete when its repair is ready and choose Save. Keep the other items at their current status until their repairs are finished.'],
          ['title'=>'Update the item’s location', 'text'=>'Open the location beside the item’s status and save where it is now. Use the workshop location while it’s in progress and the shelf location once it’s ready.'],
          ['title'=>'Check the service is marked done', 'text'=>'Use Mark done on the finished service if needed. In the worker screen, scan the service job QR to complete that service. In the demo, the navy court shoes are Complete on Ready Shelf A while the black heels are still Working in the workshop.']
        ],
      ],
    ],
    'related'=>['customer-updates','collection-and-finalisation']
  ],
  'collection-and-finalisation' => [
    'label'=>'Collect and finalise', 'title'=>'Collect and finalise an order', 'group'=>'Repair workflow',
    'intro'=>'Find the items, collect any balance and close the order.',
    'steps'=>[
      ['title'=>'Find the order and its items', 'text'=>'Search by customer or order number. Check the storage location and collect the items being returned.'],
      ['title'=>'Choose Finalise Order', 'text'=>'Choose Finalise Order. If money is still owed, the payment screen opens. Otherwise, confirm finalisation when asked.'],
      ['title'=>'Settle any remaining balance', 'text'=>'Take the remaining payment using the customer’s chosen method. Check it’s confirmed and the balance is settled.'],
      ['title'=>'Provide the receipt and hand over', 'text'=>'Finish finalising the order. Print or email the receipt and return the items to the customer.']
    ],
    'example'=>'The total was $110 and the deposit was $30. The customer pays the remaining $80 at collection, leaving a $0 balance.',
    'note'=>'Review the payment result before handing back the repair. A terminal payment in progress is not the same as a confirmed, saved payment.',
    'related'=>['quotes-and-payments','complete-repairs','customer-management']
  ],
  'customer-management' => [
    'label'=>'Customers', 'title'=>'Manage customers and repair history', 'group'=>'Running the shop',
    'intro'=>'Find customer details and look up their previous repairs.',
    'steps'=>[
      ['title'=>'Find an existing customer', 'text'=>'Search by customer name or contact details first. Check the match before adding their repair.'],
      ['title'=>'Add or update the details', 'text'=>'Choose Add Customer for someone new, or open an existing record to edit it. Check the email and mobile used for updates.'],
      ['title'=>'Review their previous work', 'text'=>'Open the customer’s record to view earlier orders. Select the item or service you need to check.'],
      ['title'=>'Use the customer on the next order', 'text'=>'Choose the existing customer when booking their next repair so their orders stay together.']
    ],
    'example'=>'Alex Taylor’s two current items belong to the same customer record, making them easier to find together.',
    'note'=>'Avoid duplicate customer records. Confirm the contact details before sending a quote, receipt or collection update.',
    'related'=>['book-in','customer-updates','collection-and-finalisation']
  ],
  'customer-updates' => [
    'label'=>'Email and SMS', 'title'=>'Custom email and SMS communications', 'group'=>'Running the shop',
    'intro'=>'Send custom email and SMS messages, quotes, receipts and collection updates from the customer’s order.',
    'steps'=>[
      ['title'=>'Check the contact details', 'text'=>'Check the customer’s mobile number and email address before sending a message.'],
      ['title'=>'Write the email or SMS', 'text'=>'Choose the quote, invoice, receipt or SMS option on the order. Edit the email draft or SMS wording for the customer’s repair, then review the message before sending.'],
      ['title'=>'Review collection notifications', 'text'=>'At the collection review in Job Flow, choose whether to send an SMS, an email or both.'],
      ['title'=>'Check the result', 'text'=>'Open Activity to check whether the message was sent. If it failed or isn’t confirmed, check the contact details and delivery feedback.']
    ],
    'example'=>'Once Alex’s items are ready and stored at A12, the collection review offers SMS and email notification choices.',
    'note'=>'Selecting a notification option is different from confirming a message was sent. Check the result and the contact details.',
    'related'=>['customer-management','complete-repairs','quotes-and-payments']
  ],
  'products-and-stock' => [
    'label'=>'Products and stock', 'title'=>'Manage services, products and stock', 'group'=>'Running the shop',
    'intro'=>'Set up services, retail products and repair parts in your catalogue.',
    'steps'=>[
      ['title'=>'Find the catalogue entry', 'text'=>'Open Product management and find the entry. Check its description, category, price and type.'],
      ['title'=>'Add or edit an entry', 'text'=>'Choose Add Product for a new entry, or edit an existing one. Select the type: service, product or part.'],
      ['title'=>'Check physical stock', 'text'=>'Check the stock quantity for products and parts. Services don’t have physical stock.'],
      ['title'=>'Use it on the order', 'text'=>'Add the service to the repair item, or add the product being sold. Check the price before taking payment.']
    ],
    'example'=>'Sole replacement is a service. Leather care cream is a product. Replacement heel blocks are repair parts.',
    'note'=>'Customer-owned items are different from your stock. Track the customer’s heels as a repair item, and the materials used through the catalogue.',
    'related'=>['book-in','complete-repairs','reports']
  ],
  'parts-and-materials' => [
    'label'=>'Parts and materials', 'title'=>'Use parts and materials in repairs', 'group'=>'Running the shop',
    'intro'=>'Add the parts used on a repair and check their quantity, price and stock.',
    'steps'=>[
      ['title'=>'Create or find the part', 'text'=>'Open Product management and find the part, or choose Add Product. Set the type to Part, enter its code, description, stock and prices, then save.'],
      ['title'=>'Check stock and price', 'text'=>'Find the part and check its stock and selling price. Parts are the components or materials used; services are the work you charge for.'],
      ['title'=>'Add it to the repair item', 'text'=>'Find the item on the order and choose Add Services or Parts. Search for the part, then choose Add.'],
      ['title'=>'Review quantity and the order total', 'text'=>'Set the quantity and check the part’s price alongside labour. Save through the payment or update steps, then check the order total and stock.']
    ]
  ],
  'staff-and-workshop' => [
    'label'=>'Staff and workshop', 'title'=>'Assign work to the team', 'group'=>'Running the shop',
    'intro'=>'Assign repairs to workers and record where the items are kept.',
    'steps'=>[
      ['title'=>'Check the worker list', 'text'=>'Open Worker management to add or update the people carrying out repairs.'],
      ['title'=>'Assign the service', 'text'=>'Select a worker for each repair service. Services on the same order can go to different people.'],
      ['title'=>'Keep the item location current', 'text'=>'Update the item’s location when it moves to another bench, department or storage area.'],
      ['title'=>'Record finished work', 'text'=>'Mark each service complete when it’s done. Check for unfinished work before making the order ready for collection.']
    ],
    'example'=>'Jamie handles the heels while Sam repairs the bag. Their work can progress independently on the same order.',
    'note'=>'Worker assignments and staff login access serve different purposes. Available controls depend on the account being used.',
    'related'=>['complete-repairs','reports']
  ],
  'reports' => [
    'label'=>'Reports', 'title'=>'Review sales and workshop reports', 'group'=>'Running the shop',
    'intro'=>'Check sales, payments and the work completed by your team.',
    'steps'=>[
      ['title'=>'Open the report you need', 'text'=>'Open the sales report and choose the weekly, monthly or other view you need.'],
      ['title'=>'Check the period and measure', 'text'=>'Check the date range and labels before comparing figures. Sales totals, payments received and worker activity show different things.'],
      ['title'=>'Review cash and staff activity', 'text'=>'Choose the cash, sales, worker or shop-assistant report. Use the orders and payments to check any figures you need to investigate.'],
      ['title'=>'Print or export where offered', 'text'=>'Select the period and use the print or export options shown to save a copy.']
    ],
    'example'=>'The sample weekly preview shows $1,200 in activity across seven days. These are demonstration figures.',
    'note'=>'Confirm the date range and the meaning of each total. An order’s repair completion and its payment timing may be different.',
    'related'=>['quotes-and-payments','staff-and-workshop','products-and-stock']
  ]
];

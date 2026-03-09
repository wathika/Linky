<?php

// node structure
class Node {
    public $data;
    public $next;

    function __construct($data) {
        $this->data = $data;
        $this->next = null;
    }
}

// display list
function displayList($head) {

    if ($head == null) {
        echo "List is empty\n";
        return;
    }

    $temp = $head;

    echo "The new list are :\n";

    while ($temp != null) {
        echo "Data = " . $temp->data . "\n";
        $temp = $temp->next;
    }
}

// count nodes
function countNodes($head) {

    $count = 0;
    $temp = $head;

    while ($temp != null) {
        $count++;
        $temp = $temp->next;
    }

    return $count;
}

// insert at end
function insertEnd(&$head, $data) {

    $newNode = new Node($data);

    if ($head == null) {
        $head = $newNode;
        return;
    }

    $temp = $head;

    while ($temp->next != null) {
        $temp = $temp->next;
    }

    $temp->next = $newNode;
}

// insert at front
function insertFront(&$head, $data) {

    $newNode = new Node($data);

    $newNode->next = $head;
    $head = $newNode;
}

// insert before position
function insertMiddle(&$head, $data, $position) {

    $count = countNodes($head);

    if ($position < 1 || $position > $count + 1) {
        echo "Invalid position\n";
        return;
    }

    if ($position == 1) {
        insertFront($head, $data);
        return;
    }

    $newNode = new Node($data);

    $temp = $head;

    for ($i = 1; $i < $position - 1; $i++) {
        $temp = $temp->next;
    }

    $newNode->next = $temp->next;
    $temp->next = $newNode;

    echo "Insertion completed successfully.\n";
}

// delete node
function deleteNode(&$head, $position) {

    if ($head == null) {
        echo "List is empty\n";
        return;
    }

    $count = countNodes($head);

    if ($position < 1 || $position > $count) {
        echo "Invalid position\n";
        return;
    }

    if ($position == 1) {

        echo "Data of node 1 which is being deleted is : " . $head->data . "\n";

        $head = $head->next;
        return;
    }

    $temp = $head;

    for ($i = 1; $i < $position - 1; $i++) {
        $temp = $temp->next;
    }

    $deleteNode = $temp->next;

    echo "Deleted node data : " . $deleteNode->data . "\n";

    $temp->next = $deleteNode->next;
}

// create initial list
function createList(&$head) {

    $n = readline("Input the number of nodes : ");

    if ($n <= 0) {
        echo "Invalid number of nodes\n";
        return;
    }

    for ($i = 1; $i <= $n; $i++) {

        $data = readline("Input data for node $i : ");

        insertEnd($head, $data);
    }

    echo "List created successfully\n";
}

// reverse display
function displayReverse($node) {

    if ($node == null) {
        return;
    }

    displayReverse($node->next);

    echo "Data = " . $node->data . "\n";
}

// sort list
function sortList(&$head) {

    if ($head == null) {
        echo "List is empty\n";
        return;
    }

    for ($i = $head; $i != null; $i = $i->next) {

        for ($j = $i->next; $j != null; $j = $j->next) {

            if ($i->data > $j->data) {

                $temp = $i->data;
                $i->data = $j->data;
                $j->data = $temp;
            }
        }
    }

    echo "List sorted successfully\n";
}

$head = null;

// menu loop
while (true) {

    echo "\n";
    echo "1 Create list\n";
    echo "2 Display list\n";
    echo "3 Count nodes\n";
    echo "4 Insert at front\n";
    echo "5 Insert in middle\n";
    echo "6 Insert at end\n";
    echo "7 Delete node\n";
    echo "8 Display reverse\n";
    echo "9 Sort list\n";
    echo "0 Exit\n";

    $choice = readline("Enter your choice : ");

    switch ($choice) {

        case 1:
            createList($head);
            break;

        case 2:
            displayList($head);
            break;

        case 3:
            echo "Total number of nodes = " . countNodes($head) . "\n";
            break;

        case 4:
            $data = readline("Input data to insert at front : ");
            insertFront($head, $data);
            break;

        case 5:
            $data = readline("Input data to insert : ");
            $pos = readline("Input position : ");
            insertMiddle($head, $data, $pos);
            break;

        case 6:
            $data = readline("Input data to insert at end : ");
            insertEnd($head, $data);
            break;

        case 7:
            $pos = readline("Input position to delete : ");
            deleteNode($head, $pos);
            break;

        case 8:
            echo "List in reverse order:\n";
            displayReverse($head);
            break;

        case 9:
            sortList($head);
            break;

        case 0:
            echo "Program ended\n";
            exit;

        default:
            echo "Invalid choice\n";
    }
}

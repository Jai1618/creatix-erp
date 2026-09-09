<?php

namespace App\Services\Student;

use App\Contracts\Student\LmsServiceInterface;

/**
 * LmsService — Concrete implementation of LmsServiceInterface.
 *
 * Uses mock/seed data to drive the LMS.  Swap with an Eloquent
 * implementation by binding a different class in AppServiceProvider.
 * Follows SOLID: Open/Closed (extend via new impl), Single Responsibility.
 */
class LmsService implements LmsServiceInterface
{
    // ─── Seed Data ────────────────────────────────────────────────────────────

    private function getCourseCatalog(): array
    {
        return [
            'cs301' => [
                'id'           => 'cs301',
                'code'         => 'CS301',
                'title'        => 'Data Structures & Algorithms',
                'instructor'   => 'Dr. Alan Turing',
                'instructor_designation' => 'Professor, CSE Dept',
                'category'     => 'Computer Science',
                'level'        => 'Intermediate',
                'total_hours'  => 48,
                'total_modules'=> 6,
                'rating'       => 4.8,
                'enrolled'     => 312,
                'color'        => 'indigo',
                'description'  => 'A rigorous exploration of fundamental data structures and algorithmic paradigms. Master arrays, linked lists, trees, graphs, sorting, and dynamic programming with real-world problem solving.',
                'modules' => [
                    [
                        'id'        => 'cs301-m1',
                        'title'     => 'Arrays & Strings',
                        'order'     => 1,
                        'duration'  => 90,
                        'status'    => 'completed', // completed | inprogress | unlocked | locked
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'cs301-m1-l1','title'=>'Introduction to Arrays','type'=>'video','duration'=>15,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/55l-aZ7_F24'],
                            ['id'=>'cs301-m1-l2','title'=>'Multidimensional Arrays','type'=>'video','duration'=>18,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/NptnmWvkbTw'],
                            ['id'=>'cs301-m1-l3','title'=>'String Manipulation Techniques','type'=>'text','duration'=>12,'status'=>'completed','content'=>"## String Manipulation\n\nStrings are sequences of characters. In most languages, they can be treated like arrays of characters.\n\n### Key Operations\n\n- **Concatenation**: Joining two strings.\n- **Substring**: Extracting a portion of a string.\n- **Reversal**: Reversing character order.\n- **Palindrome Check**: s == reverse(s)\n\n### Two-Pointer Technique\n\nUse two pointers (left, right) moving inward to solve problems like:\n\n```\nfunction isPalindrome(s):\n    l, r = 0, len(s) - 1\n    while l < r:\n        if s[l] != s[r]: return False\n        l++; r--\n    return True\n```\n\n### Common Problems\n1. Longest Common Prefix\n2. Valid Anagram\n3. String Compression\n4. Sliding Window Maximum"],
                            ['id'=>'cs301-m1-l4','title'=>'Array Algorithms – Study Notes','type'=>'pdf','duration'=>10,'status'=>'completed','pdf_url'=>'/storage/lms/array-algorithms.pdf'],
                        ],
                        'quiz' => [
                            'id'         => 'cs301-m1-q',
                            'title'      => 'Arrays & Strings – Module Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'What is the time complexity of accessing an element in an array by index?','options'=>['O(n)','O(log n)','O(1)','O(n²)'],'correct'=>2],
                                ['id'=>'q2','text'=>'Which data structure uses LIFO order?','options'=>['Queue','Stack','Array','Linked List'],'correct'=>1],
                                ['id'=>'q3','text'=>'What is the space complexity of storing n elements in a 1D array?','options'=>['O(1)','O(log n)','O(n)','O(n²)'],'correct'=>2],
                                ['id'=>'q4','text'=>'In a circular array of size n, what is the next index after n-1?','options'=>['n','n-1','0','1'],'correct'=>2],
                                ['id'=>'q5','text'=>'Two-pointer technique is most useful for solving problems on:','options'=>['Trees','Graphs','Sorted arrays/strings','Hash tables'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'cs301-m2',
                        'title'     => 'Linked Lists',
                        'order'     => 2,
                        'duration'  => 80,
                        'status'    => 'completed',
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'cs301-m2-l1','title'=>'Singly Linked Lists','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/R9PTBwOzceo'],
                            ['id'=>'cs301-m2-l2','title'=>'Doubly & Circular Lists','type'=>'video','duration'=>18,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/e9NG_a2Z084'],
                            ['id'=>'cs301-m2-l3','title'=>'Linked List Operations – Notes','type'=>'text','duration'=>10,'status'=>'completed','content'=>"## Linked List Operations\n\n### Core Operations\n| Operation | Singly LL | Doubly LL |\n|-----------|-----------|----------|\n| Insert Head | O(1) | O(1) |\n| Insert Tail | O(n) | O(1) |\n| Delete Head | O(1) | O(1) |\n| Search | O(n) | O(n) |\n\n### Reversal Algorithm\n```\nprev = null\ncurr = head\nwhile curr:\n    next = curr.next\n    curr.next = prev\n    prev = curr\n    curr = next\nreturn prev\n```\n\n### Floyd's Cycle Detection\nUse slow and fast pointers to detect cycles in O(n) time, O(1) space."],
                        ],
                        'quiz' => [
                            'id'         => 'cs301-m2-q',
                            'title'      => 'Linked Lists – Module Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'What is the time complexity of inserting at the head of a singly linked list?','options'=>['O(n)','O(log n)','O(1)','O(n²)'],'correct'=>2],
                                ['id'=>'q2','text'=>'Which pointer algorithm detects a cycle in a linked list?','options'=>['Two-pointer',"Floyd's Cycle",'Binary search','DFS'],'correct'=>1],
                                ['id'=>'q3','text'=>'A doubly linked list node contains how many pointers?','options'=>['1','2','3','4'],'correct'=>1],
                                ['id'=>'q4','text'=>'What is the space complexity of reversing a linked list iteratively?','options'=>['O(1)','O(n)','O(log n)','O(n²)'],'correct'=>0],
                                ['id'=>'q5','text'=>'Circular linked list: the last node points to:','options'=>['null','itself','the head','previous node'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'cs301-m3',
                        'title'     => 'Stacks & Queues',
                        'order'     => 3,
                        'duration'  => 75,
                        'status'    => 'inprogress',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs301-m3-l1','title'=>'Stack – LIFO Principle','type'=>'video','duration'=>16,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/I37kGX-nZEI'],
                            ['id'=>'cs301-m3-l2','title'=>'Queue – FIFO & Variants','type'=>'video','duration'=>18,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/A3ZUpyrnCbM'],
                            ['id'=>'cs301-m3-l3','title'=>'Stacks & Queues – Reference Guide','type'=>'text','duration'=>12,'status'=>'unlocked','content'=>"## Stacks & Queues\n\n### Stack Operations\n- **push(x)** — add to top, O(1)\n- **pop()** — remove from top, O(1)\n- **peek()** — view top, O(1)\n\n### Applications of Stack\n1. Expression evaluation (infix → postfix)\n2. Balanced parentheses check\n3. Undo/Redo functionality\n4. DFS traversal\n\n### Queue Variants\n| Type | Description |\n|------|-------------|\n| Simple | FIFO |\n| Circular | Wrap-around |\n| Deque | Both ends |\n| Priority | Min/Max heap |\n\n### Monotonic Stack Pattern\nUsed for problems like Next Greater Element:\n```\nfor num in arr:\n    while stack and stack[-1] < num:\n        ans[stack.pop()] = num\n    stack.push(index)\n```"],
                        ],
                        'quiz' => [
                            'id'         => 'cs301-m3-q',
                            'title'      => 'Stacks & Queues – Module Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'Which data structure is used for BFS traversal?','options'=>['Stack','Queue','Array','Heap'],'correct'=>1],
                                ['id'=>'q2','text'=>'A stack is commonly used to evaluate which type of expressions?','options'=>['Infix','Postfix','Prefix','All of the above'],'correct'=>3],
                                ['id'=>'q3','text'=>'Time complexity of enqueue and dequeue in a simple queue?','options'=>['O(n) each','O(1) each','O(log n) each','O(n) dequeue'],'correct'=>1],
                                ['id'=>'q4','text'=>'Which variant of queue allows insertion/deletion from both ends?','options'=>['Circular','Priority','Deque','Simple'],'correct'=>2],
                                ['id'=>'q5','text'=>'Monotonic stack is used to solve problems like:','options'=>['Binary search','Next Greater Element','Merge sort','BFS'],'correct'=>1],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'cs301-m4',
                        'title'     => 'Trees & Binary Search Trees',
                        'order'     => 4,
                        'duration'  => 100,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs301-m4-l1','title'=>'Tree Fundamentals & Terminology','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>'https://www.youtube.com/embed/oSWTXtMglKE'],
                            ['id'=>'cs301-m4-l2','title'=>'Binary Search Tree Operations','type'=>'video','duration'=>25,'status'=>'locked','video_url'=>'https://www.youtube.com/embed/pYT9F8_LFTM'],
                            ['id'=>'cs301-m4-l3','title'=>'AVL Trees & Rotations','type'=>'text','duration'=>15,'status'=>'locked','content'=>''],
                            ['id'=>'cs301-m4-l4','title'=>'Tree Traversal – Study PDF','type'=>'pdf','duration'=>10,'status'=>'locked','pdf_url'=>''],
                        ],
                        'quiz' => [
                            'id'         => 'cs301-m4-q',
                            'title'      => 'Trees – Module Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [],
                        ],
                    ],
                    [
                        'id'        => 'cs301-m5',
                        'title'     => 'Graph Theory & BFS/DFS',
                        'order'     => 5,
                        'duration'  => 120,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs301-m5-l1','title'=>'Graph Representations','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>''],
                            ['id'=>'cs301-m5-l2','title'=>'BFS & DFS Deep Dive','type'=>'video','duration'=>30,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'cs301-m5-q','title'=>'Graphs Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'cs301-m6',
                        'title'     => 'Dynamic Programming',
                        'order'     => 6,
                        'duration'  => 130,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs301-m6-l1','title'=>'Memoization vs Tabulation','type'=>'video','duration'=>25,'status'=>'locked','video_url'=>''],
                            ['id'=>'cs301-m6-l2','title'=>'Classic DP Problems','type'=>'video','duration'=>30,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'cs301-m6-q','title'=>'DP Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                ],
            ],

            'ee205' => [
                'id'           => 'ee205',
                'code'         => 'EE205',
                'title'        => 'Digital Logic Design',
                'instructor'   => 'Prof. Ada Lovelace',
                'instructor_designation' => 'Associate Professor, EEE Dept',
                'category'     => 'Electronics',
                'level'        => 'Beginner',
                'total_hours'  => 36,
                'total_modules'=> 5,
                'rating'       => 4.5,
                'enrolled'     => 198,
                'color'        => 'cyan',
                'description'  => 'Foundations of digital systems: boolean algebra, combinational & sequential circuits, flip-flops, counters, and memory design.',
                'modules' => [
                    [
                        'id'        => 'ee205-m1',
                        'title'     => 'Number Systems & Boolean Algebra',
                        'order'     => 1,
                        'duration'  => 70,
                        'status'    => 'completed',
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'ee205-m1-l1','title'=>'Binary, Octal & Hex Systems','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/1GSjbWt0c9M'],
                            ['id'=>'ee205-m1-l2','title'=>'Boolean Laws & Theorems','type'=>'video','duration'=>18,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/gI-qXk7XojA'],
                            ['id'=>'ee205-m1-l3','title'=>'Number Systems – Study Notes','type'=>'text','duration'=>12,'status'=>'completed','content'=>"## Number Systems\n\n### Conversions\n| From | To | Method |\n|------|-----|--------|\n| Decimal | Binary | Repeated division by 2 |\n| Binary | Decimal | Sum of powers of 2 |\n| Binary | Hex | Group 4 bits |\n| Hex | Binary | Expand each hex digit |\n\n### Boolean Postulates\n- A + 0 = A (Identity)\n- A · 1 = A (Identity)\n- A + A' = 1 (Complement)\n- A · A' = 0 (Complement)\n- A + A = A (Idempotent)\n\n### De Morgan's Theorem\n- (A·B)' = A' + B'\n- (A+B)' = A'·B'"],
                        ],
                        'quiz' => [
                            'id'         => 'ee205-m1-q',
                            'title'      => 'Number Systems Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'Binary representation of decimal 25?','options'=>['10011','11001','11010','10110'],'correct'=>1],
                                ['id'=>'q2','text'=>'De Morgan\'s theorem states (A·B)\' equals:','options'=>["A'·B'","A'+B'","A+B","A'·B"],'correct'=>1],
                                ['id'=>'q3','text'=>'Hexadecimal F equals decimal:','options'=>['14','15','16','17'],'correct'=>1],
                                ['id'=>'q4','text'=>'Boolean expression A + A\' equals:','options'=>['0','A','1','A\''],'correct'=>2],
                                ['id'=>'q5','text'=>'2\'s complement of 0110 is:','options'=>['1001','1010','1001','1111'],'correct'=>1],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'ee205-m2',
                        'title'     => 'Logic Gates & Combinational Circuits',
                        'order'     => 2,
                        'duration'  => 80,
                        'status'    => 'inprogress',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ee205-m2-l1','title'=>'AND, OR, NOT, NAND, NOR, XOR Gates','type'=>'video','duration'=>22,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/JQBRzsPhw2w'],
                            ['id'=>'ee205-m2-l2','title'=>'Half & Full Adders','type'=>'video','duration'=>20,'status'=>'unlocked','video_url'=>'https://www.youtube.com/embed/wvJc9CZcvBc'],
                            ['id'=>'ee205-m2-l3','title'=>'Combinational Design Notes','type'=>'text','duration'=>10,'status'=>'locked','content'=>"## Combinational Circuits\n\nNo memory — output depends only on current inputs.\n\n### Standard Circuits\n| Circuit | Function |\n|---------|----------|\n| Half Adder | Adds 2 bits (Sum, Carry) |\n| Full Adder | Adds 3 bits |\n| Multiplexer | Select one of N inputs |\n| Decoder | n inputs → 2ⁿ outputs |\n| Encoder | Reverse of decoder |"],
                        ],
                        'quiz' => [
                            'id'         => 'ee205-m2-q',
                            'title'      => 'Logic Gates Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'NAND gate output is 0 only when:','options'=>['Both inputs are 0','Both inputs are 1','One input is 0','One input is 1'],'correct'=>1],
                                ['id'=>'q2','text'=>'XOR gate output is 1 when:','options'=>['Both inputs same','Inputs differ','Both 0','Both 1'],'correct'=>1],
                                ['id'=>'q3','text'=>'A full adder has how many inputs?','options'=>['1','2','3','4'],'correct'=>2],
                                ['id'=>'q4','text'=>'A 4-to-1 multiplexer has how many select lines?','options'=>['1','2','3','4'],'correct'=>1],
                                ['id'=>'q5','text'=>'Universal gate refers to:','options'=>['AND gate','OR gate','NAND or NOR gate','XOR gate'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'ee205-m3',
                        'title'     => 'Karnaugh Maps & Minimisation',
                        'order'     => 3,
                        'duration'  => 60,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ee205-m3-l1','title'=>'K-Map Introduction','type'=>'video','duration'=>18,'status'=>'locked','video_url'=>''],
                            ['id'=>'ee205-m3-l2','title'=>'SOP & POS Minimisation','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'ee205-m3-q','title'=>'K-Map Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'ee205-m4',
                        'title'     => 'Sequential Circuits & Flip-Flops',
                        'order'     => 4,
                        'duration'  => 90,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ee205-m4-l1','title'=>'SR, D, JK, T Flip-Flops','type'=>'video','duration'=>25,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'ee205-m4-q','title'=>'Flip-Flops Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'ee205-m5',
                        'title'     => 'Counters & Registers',
                        'order'     => 5,
                        'duration'  => 70,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ee205-m5-l1','title'=>'Synchronous & Asynchronous Counters','type'=>'video','duration'=>22,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'ee205-m5-q','title'=>'Counters Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                ],
            ],

            'ma201' => [
                'id'           => 'ma201',
                'code'         => 'MA201',
                'title'        => 'Discrete Mathematics',
                'instructor'   => 'Prof. R. Kumar',
                'instructor_designation' => 'Professor, Mathematics Dept',
                'category'     => 'Mathematics',
                'level'        => 'Intermediate',
                'total_hours'  => 40,
                'total_modules'=> 5,
                'rating'       => 4.6,
                'enrolled'     => 256,
                'color'        => 'violet',
                'description'  => 'Logic, set theory, relations, graph theory, and combinatorics forming the mathematical backbone of computer science.',
                'modules' => [
                    [
                        'id'        => 'ma201-m1',
                        'title'     => 'Set Theory & Logic',
                        'order'     => 1,
                        'duration'  => 80,
                        'status'    => 'completed',
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'ma201-m1-l1','title'=>'Sets, Subsets & Operations','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/tyDKR4FG3Yw'],
                            ['id'=>'ma201-m1-l2','title'=>'Propositional Logic','type'=>'video','duration'=>18,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/q0LsgCDxfTs'],
                            ['id'=>'ma201-m1-l3','title'=>'Set Theory Reference Notes','type'=>'text','duration'=>10,'status'=>'completed','content'=>"## Set Theory\n\n### Set Operations\n| Operation | Symbol | Description |\n|-----------|--------|-------------|\n| Union | A ∪ B | Elements in A or B |\n| Intersection | A ∩ B | Elements in both |\n| Difference | A − B | In A but not B |\n| Complement | A' | Not in A |\n\n### Power Set\nFor a set with n elements, |P(A)| = 2ⁿ\n\n### Logic Connectives\n| Symbol | Name | Truth |\n|--------|------|-------|\n| ∧ | AND | T only if both T |\n| ∨ | OR | F only if both F |\n| ¬ | NOT | Negation |\n| → | Implies | F→T is T |\n| ↔ | Biconditional | Same truth value |"],
                        ],
                        'quiz' => [
                            'id'         => 'ma201-m1-q',
                            'title'      => 'Set Theory & Logic Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'Power set of {a,b,c} has how many elements?','options'=>['4','6','8','16'],'correct'=>2],
                                ['id'=>'q2','text'=>'A ∪ A\' equals:','options'=>['∅','A','U','A\''],'correct'=>2],
                                ['id'=>'q3','text'=>'P → Q is false only when:','options'=>['P=T,Q=T','P=F,Q=T','P=T,Q=F','P=F,Q=F'],'correct'=>2],
                                ['id'=>'q4','text'=>'Tautology is a proposition that is always:','options'=>['False','True','Undefined','Contradictory'],'correct'=>1],
                                ['id'=>'q5','text'=>'A ∩ (B ∪ C) = (A ∩ B) ∪ (A ∩ C) is called:','options'=>['Commutative','Associative','Distributive','Identity'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'ma201-m2',
                        'title'     => 'Relations & Functions',
                        'order'     => 2,
                        'duration'  => 75,
                        'status'    => 'completed',
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'ma201-m2-l1','title'=>'Relations – Types & Properties','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/iR-6FOzpbsM'],
                            ['id'=>'ma201-m2-l2','title'=>'Functions – Injective, Surjective, Bijective','type'=>'video','duration'=>22,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/xKNX8BUWR0g'],
                        ],
                        'quiz' => [
                            'id'         => 'ma201-m2-q',
                            'title'      => 'Relations & Functions Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'A function where every element in codomain has a preimage is:','options'=>['Injective','Surjective','Bijective','Partial'],'correct'=>1],
                                ['id'=>'q2','text'=>'Equivalence relation must be:','options'=>['Reflexive only','Reflexive & Symmetric','Reflexive, Symmetric & Transitive','Transitive only'],'correct'=>2],
                                ['id'=>'q3','text'=>'Number of functions from a set of 3 elements to a set of 2 elements?','options'=>['6','8','9','4'],'correct'=>1],
                                ['id'=>'q4','text'=>'A relation R is antisymmetric if:','options'=>['aRb and bRa → a=b','aRb → bRa','aRb and bRc → aRc','None of these'],'correct'=>0],
                                ['id'=>'q5','text'=>'Identity function f(x) = x is always:','options'=>['Injective only','Surjective only','Bijective','Neither'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'ma201-m3',
                        'title'     => 'Counting & Combinatorics',
                        'order'     => 3,
                        'duration'  => 70,
                        'status'    => 'inprogress',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ma201-m3-l1','title'=>'Permutations & Combinations','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/XqQTXW7XfYA'],
                            ['id'=>'ma201-m3-l2','title'=>'Pigeonhole & Inclusion-Exclusion','type'=>'video','duration'=>18,'status'=>'unlocked','video_url'=>'https://www.youtube.com/embed/NblsVHN-9a8'],
                            ['id'=>'ma201-m3-l3','title'=>'Combinatorics Notes','type'=>'text','duration'=>10,'status'=>'locked','content'=>"## Combinatorics\n\n### Counting Principles\n- **Addition Rule**: If A and B are mutually exclusive, |A ∪ B| = |A| + |B|\n- **Multiplication Rule**: |A × B| = |A| × |B|\n\n### Permutations vs Combinations\n| | Formula | Order matters |\n|-|---------|---------------|\n| Permutation P(n,r) | n!/(n-r)! | Yes |\n| Combination C(n,r) | n!/(r!(n-r)!) | No |\n\n### Pigeonhole Principle\nIf n+1 items are put into n containers, at least one container has ≥2 items."],
                        ],
                        'quiz' => [
                            'id'         => 'ma201-m3-q',
                            'title'      => 'Combinatorics Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'How many ways can 5 people sit in a row?','options'=>['25','60','120','240'],'correct'=>2],
                                ['id'=>'q2','text'=>'C(10,3) equals:','options'=>['120','720','30','210'],'correct'=>0],
                                ['id'=>'q3','text'=>'Pigeonhole principle: 13 socks in 12 drawers guarantees:','options'=>['All drawers filled','At least 2 socks in one drawer','At most 1 sock per drawer','Equal distribution'],'correct'=>1],
                                ['id'=>'q4','text'=>'Number of binary strings of length 4?','options'=>['8','12','16','32'],'correct'=>2],
                                ['id'=>'q5','text'=>'Inclusion-Exclusion for |A ∪ B| = ?','options'=>['|A|+|B|','|A|+|B|-|A∩B|','|A|·|B|','|A|-|B|'],'correct'=>1],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'ma201-m4',
                        'title'     => 'Graph Theory',
                        'order'     => 4,
                        'duration'  => 90,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ma201-m4-l1','title'=>'Graphs – Terminology & Types','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>''],
                            ['id'=>'ma201-m4-l2','title'=>'Trees, Spanning Trees, Euler Paths','type'=>'video','duration'=>22,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'ma201-m4-q','title'=>'Graph Theory Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'ma201-m5',
                        'title'     => 'Algebraic Structures',
                        'order'     => 5,
                        'duration'  => 80,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'ma201-m5-l1','title'=>'Groups, Rings & Fields','type'=>'video','duration'=>25,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'ma201-m5-q','title'=>'Algebra Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                ],
            ],

            'cs205' => [
                'id'           => 'cs205',
                'code'         => 'CS205',
                'title'        => 'Database Management Systems',
                'instructor'   => 'Dr. J. Smith',
                'instructor_designation' => 'Senior Lecturer, CSE Dept',
                'category'     => 'Computer Science',
                'level'        => 'Intermediate',
                'total_hours'  => 42,
                'total_modules'=> 5,
                'rating'       => 4.7,
                'enrolled'     => 287,
                'color'        => 'emerald',
                'description'  => 'From ER modelling and relational theory to SQL mastery, transactions, normalization, indexing, and introduction to NoSQL systems.',
                'modules' => [
                    [
                        'id'        => 'cs205-m1',
                        'title'     => 'Database Fundamentals & ER Model',
                        'order'     => 1,
                        'duration'  => 80,
                        'status'    => 'completed',
                        'quiz_passed'=> true,
                        'lessons'   => [
                            ['id'=>'cs205-m1-l1','title'=>'Introduction to DBMS','type'=>'video','duration'=>15,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/FR4QIeZaPeM'],
                            ['id'=>'cs205-m1-l2','title'=>'Entity-Relationship Diagrams','type'=>'video','duration'=>20,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/QpdhBUYk7Kk'],
                            ['id'=>'cs205-m1-l3','title'=>'ER Model – Study Notes','type'=>'text','duration'=>12,'status'=>'completed','content'=>"## Entity-Relationship Model\n\n### Key Concepts\n- **Entity**: Real-world object (Student, Course)\n- **Attribute**: Property of entity (Name, Age)\n- **Relationship**: Association between entities\n\n### Cardinality Types\n| Type | Description | Example |\n|------|-------------|--------|\n| 1:1 | One-to-One | Person ↔ Passport |\n| 1:N | One-to-Many | Teacher → Students |\n| M:N | Many-to-Many | Students ↔ Courses |\n\n### Keys\n- **Primary Key**: Uniquely identifies each tuple\n- **Foreign Key**: References another table's PK\n- **Candidate Key**: Minimal super key\n- **Composite Key**: Multiple attributes as PK"],
                        ],
                        'quiz' => [
                            'id'         => 'cs205-m1-q',
                            'title'      => 'DBMS Fundamentals Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'Which key uniquely identifies a record in a table?','options'=>['Foreign Key','Candidate Key','Primary Key','Super Key'],'correct'=>2],
                                ['id'=>'q2','text'=>'In an ER diagram, a diamond shape represents:','options'=>['Entity','Attribute','Relationship','Key'],'correct'=>2],
                                ['id'=>'q3','text'=>'A weak entity depends on:','options'=>['Itself','A strong entity','No entity','Another weak entity'],'correct'=>1],
                                ['id'=>'q4','text'=>'DBMS advantage over flat file system:','options'=>['Faster','Smaller size','Reduced data redundancy','Cheaper'],'correct'=>2],
                                ['id'=>'q5','text'=>'Many-to-many relationship requires:','options'=>['Direct join','Junction/Bridge table','Primary key only','Foreign key only'],'correct'=>1],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'cs205-m2',
                        'title'     => 'Relational Model & SQL',
                        'order'     => 2,
                        'duration'  => 90,
                        'status'    => 'inprogress',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs205-m2-l1','title'=>'Relational Algebra','type'=>'video','duration'=>22,'status'=>'completed','video_url'=>'https://www.youtube.com/embed/K7N7dGwxSmE'],
                            ['id'=>'cs205-m2-l2','title'=>'SQL Fundamentals – DDL & DML','type'=>'video','duration'=>25,'status'=>'unlocked','video_url'=>'https://www.youtube.com/embed/7S_tz1z_5bA'],
                            ['id'=>'cs205-m2-l3','title'=>'Advanced SQL – Joins & Subqueries','type'=>'text','duration'=>15,'status'=>'locked','content'=>"## Advanced SQL\n\n### JOIN Types\n```sql\n-- INNER JOIN: matching rows\nSELECT * FROM A INNER JOIN B ON A.id = B.a_id;\n\n-- LEFT JOIN: all from A + matching B\nSELECT * FROM A LEFT JOIN B ON A.id = B.a_id;\n\n-- FULL OUTER JOIN\nSELECT * FROM A FULL OUTER JOIN B ON A.id = B.a_id;\n```\n\n### Subqueries\n```sql\n-- Scalar subquery\nSELECT name FROM students\nWHERE marks = (SELECT MAX(marks) FROM students);\n\n-- Correlated subquery\nSELECT s.name FROM students s\nWHERE s.marks > (SELECT AVG(marks) FROM students\n                 WHERE dept = s.dept);\n```\n\n### Aggregate Functions\n| Function | Purpose |\n|----------|--------|\n| COUNT(*) | Row count |\n| SUM(col) | Total |\n| AVG(col) | Average |\n| MAX/MIN | Extremes |"],
                        ],
                        'quiz' => [
                            'id'         => 'cs205-m2-q',
                            'title'      => 'Relational Model & SQL Quiz',
                            'pass_score' => 60,
                            'time_limit' => 15,
                            'questions'  => [
                                ['id'=>'q1','text'=>'Which SQL command is used to retrieve data?','options'=>['INSERT','UPDATE','SELECT','DELETE'],'correct'=>2],
                                ['id'=>'q2','text'=>'INNER JOIN returns:','options'=>['All rows from left','All rows from right','Matching rows from both','All rows from both'],'correct'=>2],
                                ['id'=>'q3','text'=>'Which normal form removes partial dependencies?','options'=>['1NF','2NF','3NF','BCNF'],'correct'=>1],
                                ['id'=>'q4','text'=>'GROUP BY clause is used with:','options'=>['WHERE','HAVING','ORDER BY','FROM'],'correct'=>1],
                                ['id'=>'q5','text'=>'Projection in relational algebra corresponds to SQL:','options'=>['WHERE','FROM','SELECT (columns)','JOIN'],'correct'=>2],
                            ],
                        ],
                    ],
                    [
                        'id'        => 'cs205-m3',
                        'title'     => 'Normalization',
                        'order'     => 3,
                        'duration'  => 75,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs205-m3-l1','title'=>'1NF, 2NF, 3NF & BCNF','type'=>'video','duration'=>25,'status'=>'locked','video_url'=>''],
                            ['id'=>'cs205-m3-l2','title'=>'Functional Dependencies','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'cs205-m3-q','title'=>'Normalization Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'cs205-m4',
                        'title'     => 'Transactions & Concurrency Control',
                        'order'     => 4,
                        'duration'  => 80,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs205-m4-l1','title'=>'ACID Properties','type'=>'video','duration'=>18,'status'=>'locked','video_url'=>''],
                            ['id'=>'cs205-m4-l2','title'=>'Locking & Deadlocks','type'=>'video','duration'=>22,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'cs205-m4-q','title'=>'Transactions Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                    [
                        'id'        => 'cs205-m5',
                        'title'     => 'Indexing & NoSQL Introduction',
                        'order'     => 5,
                        'duration'  => 70,
                        'status'    => 'locked',
                        'quiz_passed'=> false,
                        'lessons'   => [
                            ['id'=>'cs205-m5-l1','title'=>'B+ Trees & Indexing','type'=>'video','duration'=>20,'status'=>'locked','video_url'=>''],
                            ['id'=>'cs205-m5-l2','title'=>'NoSQL – MongoDB Basics','type'=>'video','duration'=>18,'status'=>'locked','video_url'=>''],
                        ],
                        'quiz' => ['id'=>'cs205-m5-q','title'=>'Indexing & NoSQL Quiz','pass_score'=>60,'time_limit'=>15,'questions'=>[]],
                    ],
                ],
            ],
        ];
    }

    // ─── Interface Implementations ────────────────────────────────────────────

    public function getAllCourses(int $studentId): array
    {
        $catalog = $this->getCourseCatalog();
        return array_map(function ($course) {
            $completed = count(array_filter($course['modules'], fn($m) => $m['status'] === 'completed'));
            $inprogress = count(array_filter($course['modules'], fn($m) => $m['status'] === 'inprogress'));
            $total = count($course['modules']);
            $pct = $total > 0 ? round(($completed / $total) * 100) : 0;

            return [
                'id'          => $course['id'],
                'code'        => $course['code'],
                'title'       => $course['title'],
                'instructor'  => $course['instructor'],
                'category'    => $course['category'],
                'level'       => $course['level'],
                'total_hours' => $course['total_hours'],
                'total_modules'=> $total,
                'completed_modules' => $completed,
                'inprogress_modules'=> $inprogress,
                'progress_pct'=> $pct,
                'rating'      => $course['rating'],
                'enrolled'    => $course['enrolled'],
                'color'       => $course['color'],
                'description' => $course['description'],
            ];
        }, array_values($catalog));
    }

    public function getCourseById(string $courseId, int $studentId): ?array
    {
        $catalog = $this->getCourseCatalog();
        if (!isset($catalog[$courseId])) return null;

        $course = $catalog[$courseId];
        $completed = count(array_filter($course['modules'], fn($m) => $m['status'] === 'completed'));
        $total = count($course['modules']);

        return array_merge($course, [
            'progress_pct'      => $total > 0 ? round(($completed / $total) * 100) : 0,
            'completed_modules' => $completed,
        ]);
    }

    public function getLessonById(string $courseId, string $lessonId, int $studentId): ?array
    {
        $catalog = $this->getCourseCatalog();
        if (!isset($catalog[$courseId])) return null;

        $course = $catalog[$courseId];
        $allLessons = [];

        foreach ($course['modules'] as $module) {
            foreach ($module['lessons'] as $lesson) {
                $allLessons[] = array_merge($lesson, [
                    'module_id'    => $module['id'],
                    'module_title' => $module['title'],
                    'module_order' => $module['order'],
                ]);
            }
        }

        $found = null;
        $foundIdx = null;
        foreach ($allLessons as $idx => $l) {
            if ($l['id'] === $lessonId) {
                $found = $l;
                $foundIdx = $idx;
                break;
            }
        }

        if (!$found) return null;

        return [
            'lesson'       => $found,
            'course'       => ['id' => $course['id'], 'code' => $course['code'], 'title' => $course['title'], 'color' => $course['color']],
            'prev_lesson'  => $foundIdx > 0 ? $allLessons[$foundIdx - 1] : null,
            'next_lesson'  => $foundIdx < count($allLessons) - 1 ? $allLessons[$foundIdx + 1] : null,
            'all_lessons'  => $allLessons,
        ];
    }

    public function getQuizByModuleId(string $courseId, string $moduleId, int $studentId): ?array
    {
        $catalog = $this->getCourseCatalog();
        if (!isset($catalog[$courseId])) return null;

        foreach ($catalog[$courseId]['modules'] as $module) {
            if ($module['id'] === $moduleId) {
                return [
                    'quiz'         => $module['quiz'],
                    'module'       => ['id' => $module['id'], 'title' => $module['title'], 'order' => $module['order']],
                    'course'       => ['id' => $courseId, 'code' => $catalog[$courseId]['code'], 'title' => $catalog[$courseId]['title']],
                    'quiz_passed'  => $module['quiz_passed'],
                ];
            }
        }
        return null;
    }

    public function markLessonComplete(string $courseId, string $lessonId, int $studentId): array
    {
        // In production: persist to DB. Here we return success.
        return ['success' => true, 'message' => 'Lesson marked as complete.'];
    }

    public function submitQuiz(string $courseId, string $moduleId, int $studentId, array $answers): array
    {
        $catalog = $this->getCourseCatalog();
        if (!isset($catalog[$courseId])) return ['success' => false];

        $quiz = null;
        foreach ($catalog[$courseId]['modules'] as $module) {
            if ($module['id'] === $moduleId) {
                $quiz = $module['quiz'];
                break;
            }
        }

        if (!$quiz || empty($quiz['questions'])) {
            return ['score' => 0, 'passed' => false, 'correct' => 0, 'total' => 0];
        }

        $correct = 0;
        $results = [];
        foreach ($quiz['questions'] as $q) {
            $submitted = $answers[$q['id']] ?? null;
            $isCorrect = $submitted !== null && (int)$submitted === $q['correct'];
            if ($isCorrect) $correct++;
            $results[] = [
                'question_id'   => $q['id'],
                'submitted'     => $submitted,
                'correct_index' => $q['correct'],
                'is_correct'    => $isCorrect,
            ];
        }

        $total = count($quiz['questions']);
        $score = $total > 0 ? round(($correct / $total) * 100) : 0;
        $passed = $score >= $quiz['pass_score'];

        return [
            'score'   => $score,
            'passed'  => $passed,
            'correct' => $correct,
            'total'   => $total,
            'results' => $results,
        ];
    }
}

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 02, 2026 at 05:54 PM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dsa_tracker`
--
CREATE DATABASE IF NOT EXISTS `dsa_tracker` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `dsa_tracker`;

-- --------------------------------------------------------

--
-- Table structure for table `dsa_questions`
--

CREATE TABLE `dsa_questions` (
  `id` int UNSIGNED NOT NULL,
  `leetcode_number` int UNSIGNED NOT NULL,
  `question_name` varchar(255) NOT NULL,
  `leetcode_url` varchar(500) DEFAULT NULL,
  `topic` varchar(100) NOT NULL,
  `difficulty` enum('Easy','Medium','Hard') NOT NULL,
  `scheduled_date` date NOT NULL,
  `solved_date` date DEFAULT NULL,
  `status` enum('pending','solved') NOT NULL DEFAULT 'pending',
  `code_path` varchar(500) NOT NULL,
  `code_filename` varchar(255) NOT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dsa_questions`
--

INSERT INTO `dsa_questions` (`id`, `leetcode_number`, `question_name`, `leetcode_url`, `topic`, `difficulty`, `scheduled_date`, `solved_date`, `status`, `code_path`, `code_filename`, `notes`, `created_at`, `updated_at`) VALUES
(6, 169, 'Majority Element', 'https://leetcode.com/problems/majority-element', 'Arrays', 'Easy', '2026-10-23', '2026-10-23', 'solved', 'uploads/solutions/b2c921b01c29ec3b9de77a8802ce862f.java', 'Majority1.java', '/*\r\n * APPROACH: Boyer-Moore Voting Algorithm\r\n * \r\n * 1. Intuition: The majority element appears > n/2 times, meaning its count \r\n *    outnumbers the combined total of all other elements combined. \r\n * 2. Logic: Traverse the array maintaining a \'candidate\' and a \'count\'.\r\n *    - If count drops to 0, elect the current element as the new candidate.\r\n *    - If the element matches the candidate, increment count. Otherwise, decrement it.\r\n * 3. Result: The last standing candidate is guaranteed to be the majority element.\r\n * \r\n * Time Complexity: O(n) | Space Complexity: O(1)\r\n */', '2026-10-29 14:02:19', '2026-10-29 14:02:19'),
(7, 53, 'Maximum Subarray', 'https://leetcode.com/problems/maximum-subarray', 'Arrays', 'Medium', '2026-10-24', '2026-10-24', 'solved', 'uploads/solutions/b9d546f4ad0a03a2cb7b990df5857dac.java', 'KadanesAlgorithm.java', '/*\r\n * APPROACH: Kadane\'s Algorithm\r\n * \r\n * 1. Intuition: A subarray with a negative sum can never contribute to\r\n * maximizing\r\n * the sum of any subsequent subarray. It acts as a \"burden\" and should be\r\n * dropped.\r\n * 2. Logic: Traverse the array while keeping a running \'curr\' sum.\r\n * - Add the current number to \'curr\'.\r\n * - Update \'max_sum\' if \'curr\' is greater than the best sum found so far.\r\n * - If \'curr\' drops below 0, reset \'curr\' to 0 (effectively discarding the\r\n * previous subarray).\r\n * \r\n * Time Complexity: O(n) — Single linear pass through the array.\r\n * Space Complexity: O(1) — Uses constant extra space.\r\n */', '2026-10-29 14:14:18', '2026-10-29 14:14:18'),
(8, 229, 'Majority Element II', 'https://leetcode.com/problems/majority-element-ii', 'Arrays', 'Medium', '2026-10-25', '2026-10-25', 'solved', 'uploads/solutions/83528a18a88c3a31a370afc1b0c72681.java', 'Majority2.java', '/*\r\n * APPROACH: Extended Boyer-Moore Voting Algorithm\r\n * \r\n * 1. Intuition: Mathematically, an array can have at most TWO elements that\r\n * appear\r\n * more than ⌊ n/3 ⌋ times. Instead of tracking one majority element, we track\r\n * two.\r\n * 2. Phase 1 (Voting): Keep two candidates and two counters.\r\n * - If a number matches a candidate, increment its count.\r\n * - If a counter hits 0, grab the current number as the new candidate.\r\n * - If it matches neither and counters are > 0, decrement BOTH counters (3\r\n * distinct elements cancel each other out).\r\n * 3. Phase 2 (Verification): Since the algorithm only guarantees potential\r\n * candidates,\r\n * we run a second loop to manually count frequencies and confirm if they\r\n * actually exceed n/3.\r\n * \r\n * Time Complexity: O(n) — Two independent linear passes.\r\n * Space Complexity: O(1) — Constant auxiliary space (excluding the output array\r\n * list).\r\n */', '2026-10-29 14:23:24', '2026-10-29 14:23:24'),
(9, 152, 'Maximum Product Subarray', 'https://leetcode.com/problems/maximum-product-subarray', 'Arrays', 'Medium', '2026-10-25', '2026-10-25', 'solved', 'uploads/solutions/12906f3c7c2c6f0032bd75933f4c6a9e.java', 'MaxProductSubarray.java', '/*\r\n * APPROACH: Dynamic Programming / Modified Kadane\'s Algorithm\r\n * \r\n * 1. Intuition: Unlike subarray sums, a very small negative product can instantly \r\n *    become a massive positive product if it is multiplied by another negative number.\r\n * 2. Logic: Track both the maximum product (`cMax`) and minimum product (`cMin`) up to the current position.\r\n *    - When encountering a negative number, swap `cMax` and `cMin` because:\r\n *      (Large Positive) * (Negative) = (Small Negative)\r\n *      (Small Negative) * (Negative) = (Large Positive)\r\n *    - Update `cMax` and `cMin` by choosing between starting a new subarray (`num`) \r\n *      or multiplying into the existing chain (`num * cMax` / `num * cMin`).\r\n * \r\n * Time Complexity: O(n) — Single linear scan over the array.\r\n * Space Complexity: O(1) — Only standard integer variables are used.\r\n */', '2026-10-29 14:32:02', '2026-10-30 06:47:22'),
(10, 75, 'Sort Colours', 'https://leetcode.com/problems/sort-colors', 'Arrays', 'Medium', '2026-10-26', '2026-10-26', 'solved', 'uploads/solutions/21cf7c0293dd8acc1afceff01f43277d.java', '_0_1_2sArraySorting.java', '/*\r\n * APPROACH: Dutch National Flag Algorithm (Three-Pointer Approach)\r\n * \r\n * 1. Intuition: We conceptually divide the array into 4 zones using 3 pointers:\r\n *    - [0 to low-1]       -> Zone of 0s\r\n *    - [low to mid-1]     -> Zone of 1s\r\n *    - [mid to high]      -> Unexplored zone\r\n *    - [high+1 to end]    -> Zone of 2s\r\n * \r\n * 2. Logic: The \'mid\' pointer scans the unexplored elements:\r\n *    - If arr[mid] == 0: Swap it into the 0s zone (with low). Move both low and mid forward.\r\n *    - If arr[mid] == 1: Leave it in place. Just move mid forward.\r\n *    - If arr[mid] == 2: Swap it into the 2s zone (with high). Shrink high backward. \r\n *      (Do NOT increment mid here because the new element swapped from high is unexplored).\r\n * \r\n * Time Complexity: O(n) — Single linear pass through the array.\r\n * Space Complexity: O(1) — Constant extra space used for inplace swaps.\r\n */', '2026-10-29 14:40:43', '2026-10-30 06:47:48'),
(11, 442, 'Find All Duplicates in an Array', 'https://leetcode.com/problems/find-all-duplicates-in-an-array', 'Arrays', 'Medium', '2026-10-27', '2026-10-27', 'solved', 'uploads/solutions/75ee009ca319dd6b8c209cf828ddac52.java', 'FindDuplicate.java', '/*\r\n * APPROACH: In-place Hashing / Negative Marking Strategy\r\n * \r\n * 1. Intuition: The problem states that elements are in the range [1, n] and appear at most twice.\r\n *    Since the values map perfectly to valid array indices (0 to n-1), we can use the array itself \r\n *    as a hash map to track visits without using extra space.\r\n * 2. Logic: Traverse the array and treat the absolute value of each element minus 1 as an `index`.\r\n *    - Check the value at `nums[index]`.\r\n *    - If `nums[index]` is already negative, it means we have seen this number before. Add it to our `result`.\r\n *    - If it is positive, flip its sign to negative (`-nums[index]`) to mark it as visited.\r\n * \r\n * Time Complexity: O(n) — Single linear pass through the array.\r\n * Space Complexity: O(1) — Modifies the array in place, consuming zero extra memory (excluding the output list).\r\n */', '2026-10-29 14:49:37', '2026-10-30 06:48:08'),
(12, 88, 'Merge Sorted Array', 'https://leetcode.com/problems/merge-sorted-array', 'Arrays', 'Easy', '2026-10-30', '2026-10-30', 'solved', 'uploads/solutions/8b46f0ca8172fa35e0e9338334ac97b2.java', 'MergeSort.java', '/*\r\n * APPROACH: Three-Pointer (Reverse In-Place Merge)\r\n * \r\n * 1. Intuition: Since `nums1` has enough trailing padding to hold both arrays, \r\n *    we place the largest elements at the very end first, working backwards.\r\n * 2. Logic: Compare items at `p1` and `p2`. \r\n *    - Write the larger one to `nums1[end]`.\r\n *    - The `p1 >= 0` guard safely prevents out-of-bounds exceptions when `nums1` elements run out early.\r\n * \r\n * Time Complexity: O(m + n) — Linear scan from the back.\r\n * Space Complexity: O(1) — Done in-place with zero external allocations.\r\n */', '2026-10-30 07:22:23', '2026-10-30 13:14:41'),
(13, 11, 'Container With Most Water', 'https://leetcode.com/problems/container-with-most-water', 'Arrays', 'Medium', '2026-10-29', '2026-10-29', 'solved', 'uploads/solutions/7198886507f6152067741c6215296b3a.java', 'BucketWithMostWater.java', '/*\r\n * APPROACH: Two-Pointer Approach (Greedy Choice)\r\n * \r\n * 1. Intuition: The capacity of water is constrained by the shorter line and the distance between pointers.\r\n *    Starting with maximum width (pointers at extreme ends) gives us our baseline.\r\n * 2. Logic: Move pointers inwards step-by-step.\r\n *    - Calculate the area between `left` and `right`.\r\n *    - Update `maxArea` if the current calculation is higher.\r\n *    - Shifting the longer boundary inwards can never increase area because width drops and height stays capped.\r\n *    - Therefore, greedily advance the shorter pointer to explore taller vertical lines.\r\n * \r\n * Time Complexity: O(n) — Single linear sweep of the array elements.\r\n * Space Complexity: O(1) — Constant memory space allocation.\r\n */', '2026-10-30 07:32:04', '2026-10-30 07:32:04'),
(14, 167, '167. Two Sum II - Sorted Input', 'https://leetcode.com/problems/two-sum-ii-input-array-is-sorted', 'Arrays', 'Medium', '2026-10-28', '2026-10-28', 'solved', 'uploads/solutions/fff00e3fb8323e4d3d2b9ccf5062563f.java', 'TwoSumIISorted.java', '/*\r\n * APPROACH: Two-Pointer Approach (Target Sum)\r\n * \r\n * 1. Intuition: Because the input array is already sorted, we can use two pointers \r\n *    at opposite ends to confidently adjust our sum. If the current sum is too small, \r\n *    moving the left pointer up increases it. If the sum is too large, moving the right pointer down decreases it.\r\n * 2. Logic: Maintain `left` and `right` indices.\r\n *    - Calculate `sum = nums[left] + nums[right]`.\r\n *    - If `sum == target`, return the 1-indexed positions (`left + 1`, `right + 1`).\r\n *    - If `sum < target`, increment `left` to search for a larger value.\r\n *    - If `sum > target`, decrement `right` to search for a smaller value.\r\n * \r\n * Time Complexity: O(n) — Single linear scan with two pointers.\r\n * Space Complexity: O(1) — In-place evaluation with constant auxiliary variables.\r\n */', '2026-10-30 07:40:00', '2026-10-30 07:40:00'),
(15, 15, '3Sum', 'https://leetcode.com/problems/3sum', 'Arrays', 'Medium', '2026-10-31', '2026-10-31', 'solved', 'uploads/solutions/f40c9f9363ab3c51f3d5dcf5ad9be654.java', 'ThreeSum.java', '* APPROACH: Sorted Two-Pointer (Fix One + Two Sum Sorted)\r\n * \r\n * 1. Intuition: To avoid an O(n³) brute-force solution, we sort the array first. \r\n *    We then iterate through the array, fixing one element `num[i]` at a time, \r\n *    and transform the problem into finding a pair that sums to `0 - num[i]`.\r\n * 2. Logic: \r\n *    - Sort the array to allow the two-pointer approach and easily skip duplicates.\r\n *    - Loop `i` from `0` to `n-3`. Skip duplicates for `num[i]` using `if (i > 0 && num[i] == num[i-1]) continue;`.\r\n *    - Set up pointers `left = i + 1` and `right = n - 1`.\r\n *    - Calculate the triplet sum. If it equals 0, add it to the result and advance both pointers.\r\n *    - Crucial: Use internal `while` loops to skip duplicate values for `left` and `right` to prevent duplicate triplets.\r\n * \r\n * Time Complexity: O(n²) — Sorting takes O(n log n), and the nested loop + two-pointer takes O(n²).\r\n * Space Complexity: O(1) or O(n) — Depending on the space used by the internal sorting algorithm library.', '2026-10-30 07:55:26', '2026-10-31 09:19:46'),
(26, 18, '4Sum', 'https://leetcode.com/problems/4sum', 'Arrays', 'Medium', '2026-11-01', '2026-11-01', 'solved', 'uploads/solutions/fbb48f9e17df7df0d4a956189a530e44.java', 'FourSum.java', '*\r\n * APPROACH: Nested Two-Pointer (Fix Two Elements + Two Sum Sorted)\r\n * \r\n * 1. Intuition: We scale the 3Sum approach up by adding a second nested loop. We fix \r\n *    the first two elements `nums[i]` and `nums[j]`, then treat the remaining problem \r\n *    as a standard sorted Two-Pointer search for a pair that rounds out the target.\r\n * \r\n * 2. CRITICAL TRAP (Integer Overflow): Adding four large integers can exceed Java\'s \r\n *    int limit (2^31 - 1). We must cast the running sum calculation to a 64-bit `long` \r\n *    to pass extreme test cases on LeetCode.\r\n * \r\n * Time Complexity: O(n³) — Two nested loops plus a linear two-pointer search loop.\r\n * Space Complexity: O(1) or O(n) — Only modifying variables, sorting overhead depends on JVM implementation.\r\n */', '2026-10-30 14:46:35', '2026-11-01 11:14:18'),
(27, 31, 'Next Permutation', 'https://leetcode.com/problems/next-permutation', 'Arrays', 'Medium', '2026-11-02', '2026-11-02', 'solved', 'uploads/solutions/b3aa699105ccd7562158ca774d3d8fc2.java', 'NextPermutation.java', '/*\r\n * APPROACH: Single-Pass Peak Analysis (Lexicographical Next Permutation)\r\n * \r\n * 1. Intuition: To find the next largest lexicographical sequence, we locate the first \r\n *    element from the right that breaks a strictly decreasing trend. This element is our `pivot`.\r\n * 2. Logic:\r\n *    - Phase 1 (Find Pivot): Scan from back to front. Locate the first index `i` where `nums[i] < nums[i+1]`.\r\n *    - Phase 2 (Find Successor): If a pivot exists, scan from back to front again to find the first \r\n *      element larger than `nums[pivot]`. Swap these two values.\r\n *    - Phase 3 (Reverse Tail): To make the sequence as small as possible after the pivot point, \r\n *      use a two-pointer loop to reverse everything strictly to the right of the `pivot`.\r\n * \r\n * Time Complexity: O(n) — A maximum of three linear array scans.\r\n * Space Complexity: O(1) — Done strictly in-place.\r\n */', '2026-10-30 14:53:09', '2026-11-02 10:18:14'),
(28, 1, 'Two Sum', 'https://leetcode.com/problems/two-sum', 'Arrays', 'Easy', '2026-11-04', '2026-11-04', 'solved', 'uploads/solutions/5df14d5d53d6ebd2bef807a9b419278e.java', 'TwoSum.java', '/*\r\n * APPROACH: Hashing Technique (Complement Mapping)\r\n * \r\n * 1. Intuition: For any current element `x`, we can find if its matching partner \r\n *    `complement = target - x` already exists in the array. Storing seen elements \r\n *    in a hash table allows us to check for this partner instantly.\r\n * 2. Logic: Iterate through the array step-by-step.\r\n *    - Calculate `compliment = target - nums[i]`.\r\n *    - Check if `map` contains the `compliment`. If it does, we found the pair! \r\n *      Return the indices: the complement\'s index from the map, and the current index `i`.\r\n *    - If it doesn\'t exist, store the current number `nums[i]` and its index `i` in the map for future matches.\r\n * \r\n * Time Complexity: O(n) — A single linear scan through the array with O(1) average lookup times.\r\n * Space Complexity: O(n) — In the worst case, the HashMap grows to store all elements.\r\n */', '2026-10-30 15:22:12', '2026-11-04 05:13:00'),
(29, 217, 'Contains Duplicate', 'https://leetcode.com/problems/contains-duplicate', 'Arrays', 'Easy', '2026-11-05', '2026-11-05', 'solved', 'uploads/solutions/9d82b57d39942c7582d556976da056fc.java', 'ContainsDuplicate.java', 'Approach: Hash Set\r\n- Logic: Iterate through nums, adding each to a HashSet. If set.add() returns false, a duplicate is found.\r\n- Time Complexity: O(n) - Single pass with O(1) average lookup/insertion.\r\n- Space Complexity: O(n) - Worst case stores all elements in the set.', '2026-10-30 21:34:46', '2026-11-05 05:20:31'),
(30, 42, 'Trapping Rain Water', 'https://leetcode.com/problems/trapping-rain-water', 'Arrays', 'Hard', '2026-11-03', '2026-11-03', 'solved', 'uploads/solutions/3f721a07fbc1baa2fca211b1260b4a4d.java', 'TrappingRainWater.java', 'Approach: Two Pointers (Optimal)\r\n\r\n- Logic: \r\n  The amount of water trapped above any bar is limited by the minimum of the maximum heights to its left and right, minus the bar\'s own height: water[i] = min(leftMax, rightMax) - height[i].\r\n  Instead of precomputing these maximums using extra arrays, we maintain two pointers (`left` and `right`) moving inward, alongside variables `leftMax` and `rightMax`. \r\n  Since the side with the smaller height limits the water level regardless of what lies between the pointers, we can decisively calculate the water trapped at the smaller height\'s index. If `height[left] <= height[right]`, we update `leftMax` and add `leftMax - height[left]` to our total, then advance `left`. Otherwise, we process the `right` side similarly.\r\n\r\n- Time Complexity: O(n)\r\n  We iterate through the array from both ends using two pointers. Every iteration advances either the `left` pointer or decrements the `right` pointer, ensuring each element is visited exactly once.\r\n\r\n- Space Complexity: O(1)\r\n  The calculation is done in-place. We only maintain a few primitive integer variables (`left`, `right`, `leftMax`, `rightMax`, and `water`) to track the states, requiring constant auxiliary memory.', '2026-10-30 21:43:36', '2026-11-03 19:29:51'),
(31, 242, 'Valid Anagram', 'https://leetcode.com/problems/valid-anagram', 'Arrays', 'Easy', '2026-11-06', '2026-11-06', 'solved', 'uploads/solutions/076f884dee69e210c6a6eedeab0e8d05.java', 'ValidAnagram.java', 'Approach: Single Array Frequency Matching with Early Termination\r\n\r\n- Logic:\r\n  We initialize a single frequency array of size 26 for the lowercase English alphabet.\r\n  Instead of utilizing .toCharArray(), which introduces unexpected memory overhead by instantiating new objects on the heap, we scan strings directly via .charAt().\r\n  In the first pass, we map out the complete character layout of string `s` by incrementing indices.\r\n  In the second pass, we process string `t`. Rather than checking the entire frequency bounds at the very end of execution, we decrement and immediately check if any bucket value drops below zero. If it does, string `t` possesses more occurrences of that character than string `s`, permitting an instant early exit.\r\n\r\n- Time Complexity: O(n)\r\n  The routine scans the length of the string twice in the worst-case scenario, maintaining linear runtime complexity.\r\n\r\n- Space Complexity: O(1)\r\n  The strategy preserves constant stack bounds by strictly reserving a static 26-slot reference layout.', '2026-10-30 22:20:03', '2026-11-06 06:06:32'),
(32, 49, 'Group Anagrams', 'https://leetcode.com/problems/group-anagrams', 'Arrays', 'Medium', '2026-11-07', '2026-11-07', 'solved', 'uploads/solutions/0df445723e1681ba4f0e2dfa833e3658.java', 'GroupAnagrams.java', 'Approach: Categorization by Frequency Key (Hash Map)\r\n\r\n- Logic: \r\n  Two strings are anagrams if and only if they have the exact same character counts. We can group strings by generating a unique \"signature\" or key based on their character frequencies.\r\n  We iterate through each string in the input array. For each string, we compute its character count using a fixed-size integer array of size 26 (for lowercase English letters). \r\n  We convert this frequency array into a unique string key by joining the counts with a delimiter (e.g., `#1#0#1...`). This delimiter prevents collisions between double-digit counts (like 1 and 11).\r\n  We maintain a Hash Map where the generated signature acts as the key, and the value is a list of strings that share this signature. If the key doesn\'t exist, we instantiate a new list. We then append the current string to the corresponding list. Finally, we wrap the map\'s values in a new ArrayList to return the grouped results.\r\n\r\n- Time Complexity: O(n * k)\r\n  Where n is the number of strings in the array and k is the maximum length of a string. For each string, we loop through its characters to build the frequency array, and then loop a fixed 26 times to build the string key. Map lookups and insertions operate in O(1) average time.\r\n\r\n- Space Complexity: O(n * k)\r\n  In the worst-case scenario where all strings are completely unique, the Hash Map will store all n strings of max length k as keys and values. The temporary frequency arrays and StringBuilders take O(1) constant auxiliary space since their bounds are statically fixed at 26.', '2026-10-30 22:54:42', '2026-11-07 16:37:01'),
(33, 128, 'Longest Consecutive Sequence', 'https://leetcode.com/problems/longest-consecutive-sequence', 'Arrays', 'Medium', '2026-11-08', '2026-11-08', 'solved', 'uploads/solutions/8a846f58d31e96626449d603effdba18.java', 'ConsequtiveSequence.java', '/*\r\n * APPROACH: HashSet + Sequence Starting Point\r\n *\r\n * 1. Insert all array elements into a HashSet.\r\n *    This removes duplicates and provides O(1) average lookup.\r\n *\r\n * 2. Iterate through the HashSet.\r\n *\r\n * 3. Check whether (num - 1) exists.\r\n *    If yes, skip the element because it is not the\r\n *    beginning of a consecutive sequence.\r\n *\r\n * 4. If (num - 1) does not exist, it is a starting point.\r\n *    Count consecutive elements by checking num + 1,\r\n *    num + 2, and so on.\r\n *\r\n * 5. Update maxCount with the longest sequence found.\r\n *\r\n * KEY INSIGHT:\r\n * Only start counting from the first element of a sequence.\r\n * This avoids repeatedly traversing the same sequence.\r\n *\r\n * TIME COMPLEXITY: O(n) average\r\n * SPACE COMPLEXITY: O(n)\r\n */', '2026-11-01 11:18:35', '2026-11-08 09:15:21'),
(34, 238, 'Product of Array Except Self', 'https://leetcode.com/problems/product-of-array-except-self', 'Arrays', 'Medium', '2026-11-09', '2026-11-09', 'solved', 'uploads/solutions/83f0fc645e7ca3d7568210dbe38d3ccc.java', 'ProductExceptSelf.java', '# Product of Array Except Self\r\n\r\nCalculates the product of all elements except `nums[i]` in **$O(N)$ time** and **$O(1)$ extra space** without using division.\r\n\r\n## 💡 Approach\r\n* **Prefix Pass (Left $\\rightarrow$ Right):** Stores the running product of all elements to the left of `i` in `ans[i]`.\r\n* **Suffix Pass (Right $\\rightarrow$ Left):** Multiplies `ans[i]` by a running `suffix` variable holding the product of all elements to the right of `i`.\r\n\r\n## ⏱️ Complexity\r\n* **Time Complexity:** $O(N)$ — Loops through the array twice sequentially.\r\n* **Space Complexity:** $O(1)$ — Reuses the output array; only uses two scalar variables (`prefix`, `suffix`).', '2026-11-01 22:51:19', '2026-11-09 14:47:51'),
(35, 881, 'Boats to Save People', 'https://leetcode.com/problems/boats-to-save-people', 'Arrays', 'Medium', '2026-11-10', '2026-11-10', 'solved', 'uploads/solutions/7657b243ac0d6deb61789324628e3767.java', 'BoatsToSavePeople.java', '/*\r\n * Approach: Counting Sort + Two Pointers\r\n *\r\n * 1. Create a frequency array `buckets` of size `limit + 1`.\r\n * 2. Count the occurrences of each person\'s weight.\r\n * 3. Initialize light = 1 and heavy = limit.\r\n * 4. Advance light forward and heavy backward to skip empty buckets (<= 0).\r\n * 5. If light > heavy, break as all people have been rescued.\r\n * 6. Always place the heaviest person in a boat (boats++, buckets[heavy]--).\r\n * 7. If light + heavy <= limit, pair the lightest person too (buckets[light]--).\r\n * 8. Continue until light > heavy.\r\n *\r\n * Key Observation:\r\n * Since weights are bounded by `limit`, counting frequencies avoids O(n log n)\r\n * comparison sorting, allowing pointers to operate directly on weight values.\r\n *\r\n * Time Complexity: O(n + limit)\r\n * Space Complexity: O(limit)\r\n */', '2026-11-09 20:54:10', '2026-11-10 07:27:24'),
(36, 560, 'Subarray Sum Equals K', 'https://leetcode.com/problems/subarray-sum-equals-k', 'Arrays', 'Medium', '2026-11-11', '2026-11-11', 'solved', 'uploads/solutions/5f1566222625ef6fd5615147ddedc334.java', 'SubarraySumEqualsK.java', '/*\r\n * Approach: Prefix Sum + HashMap\r\n *\r\n * 1. Initialize prefixSum = 0 and count = 0.\r\n * 2. Initialize HashMap with {0: 1}.\r\n * 3. Traverse the array and calculate the prefix sum.\r\n * 4. Calculate required = prefixSum - k.\r\n * 5. If required exists in the HashMap, add its frequency to count.\r\n * 6. Update the frequency of the current prefix sum.\r\n * 7. Return count.\r\n *\r\n * Key Observation:\r\n * Store prefixSum -> frequency.\r\n * Every occurrence of the required prefix sum represents\r\n * another valid subarray ending at the current index.\r\n *\r\n * Time Complexity: O(n) average\r\n * Space Complexity: O(n)\r\n */', '2026-11-09 20:56:01', '2026-11-11 18:11:05'),
(37, 912, 'Sort an Array', 'https://leetcode.com/problems/sort-an-array', 'Arrays', 'Medium', '2026-11-12', '2026-11-12', 'solved', 'uploads/solutions/66a7d7d434d11b8b779106733324b9e0.java', 'SortAnArray.java', '/*\r\n * Approach: Divide and Conquer (Merge Sort)\r\n *\r\n * 1. Divide the array into two halves using the midpoint.\r\n * 2. Recursively divide until each subarray contains one element.\r\n * 3. Merge the two sorted halves using two pointers.\r\n * 4. Compare elements and copy the smaller one into a temporary array.\r\n * 5. Copy the remaining elements from either half.\r\n * 6. Copy the temporary array back into the original array.\r\n * 7. Continue merging until the entire array is sorted.\r\n *\r\n * Key Observation:\r\n * A single-element array is already sorted.\r\n * Two sorted halves can be merged in linear time.\r\n *\r\n * Time Complexity: O(n log n)\r\n * Space Complexity: O(n)\r\n */', '2026-11-09 20:58:09', '2026-11-12 03:30:24'),
(38, 122, 'Best Time to Buy and Sell Stock II', 'https://leetcode.com/problems/best-time-to-buy-and-sell-stock-ii', 'Arrays', 'Medium', '2026-11-13', '2026-11-13', 'solved', 'uploads/solutions/34431100ca8300a891237ed49fcef968.java', 'BestTimeToBuyAndSellStockII.java', '/*\r\n * Approach: Peak-Valley (Two Pointers)\r\n *\r\n * 1. Initialize i = 0 and maxProfit = 0.\r\n *\r\n * 2. Find the local valley (buying point):\r\n *    Move i forward while prices[i] >= prices[i + 1].\r\n *\r\n * 3. Store the valley price.\r\n *\r\n * 4. Find the local peak (selling point):\r\n *    Move i forward while prices[i] <= prices[i + 1].\r\n *\r\n * 5. Store the peak price.\r\n *\r\n * 6. Add (peak - valley) to maxProfit.\r\n *    Repeat until the array ends.\r\n *\r\n * Key observation:\r\n * Buy at a local valley and sell at the next local peak.\r\n * Equal prices can be skipped.\r\n *\r\n * Time Complexity: O(n)\r\n * Auxiliary Space: O(1)\r\n */', '2026-11-10 17:12:55', '2026-11-13 17:59:07'),
(39, 680, 'Valid Palindrome II', 'https://leetcode.com/problems/valid-palindrome-ii', 'Arrays', 'Easy', '2026-11-14', '2026-11-14', 'solved', 'uploads/solutions/0930394ccbc23bc40ce28671a8e4f62f.java', 'ValidPalindromeII.java', '/*\r\n * Approach: Two Pointers + At Most One Deletion\r\n *\r\n * 1. Start with left = 0 and right = n - 1.\r\n * 2. Move both pointers inward while characters match.\r\n * 3. At the first mismatch, check two possibilities:\r\n *      a. Skip left:  isPalindrome(left + 1, right)\r\n *      b. Skip right: isPalindrome(left, right - 1)\r\n * 4. Return true if either substring is a palindrome.\r\n *\r\n * Key observation:\r\n * Only one deletion is allowed, so we only need to\r\n * handle the first mismatch.\r\n *\r\n * Time Complexity: O(n)\r\n * Space Complexity: O(1)\r\n */', '2026-11-10 17:15:30', '2026-11-14 04:59:33'),
(40, 704, 'Binary Search', 'https://leetcode.com/problems/binary-search', 'Binary Search', 'Easy', '2026-11-15', '2026-11-15', 'solved', 'uploads/solutions/b649b15f1ef61f744f03b372c00ba010.java', 'BinarySearch.java', '***SIMPLE BINARY SEARCH APPROACH***', '2026-11-10 17:17:55', '2026-11-15 08:17:23'),
(41, 35, 'Search Insert Position', 'https://leetcode.com/problems/search-insert-position', 'Binary Search', 'Easy', '2026-11-16', '2026-11-16', 'solved', 'uploads/solutions/251dae3ad368a936cb94edbd078b3f0b.java', 'SearchInsertPosition.java', '### Intuition\r\nSince the input array is already sorted and we need an $O(\\log n)$ runtime, **Binary Search** is the optimal approach. If the target isn\'t present, the left pointer (`low`) naturally lands on the exact index where the target should be inserted to maintain sorted order.\r\n\r\n### Approach\r\n1. **Initialize Pointers:** Set `low = 0` and `high = nums.length - 1` to define the search boundaries.\r\n2. **Binary Search Loop:** While `low <= high`, calculate the middle index `mid = low + (high - low) / 2` to prevent potential integer overflow.\r\n3. **Compare & Narrow Search Space:**\r\n   - If `nums[mid] == target`, return `mid` immediately.\r\n   - If `target > nums[mid]`, move the left boundary up (`low = mid + 1`).\r\n   - If `target < nums[mid]`, move the right boundary down (`high = mid - 1`).\r\n4. **Return Insertion Index:** If the loop ends without finding the target, `low` points to the first element greater than `target` (or `nums.length` if `target` is larger than all elements). Return `low`.\r\n\r\n### Complexity\r\n- **Time Complexity:** $O(\\log n)$ — The search space is halved during each iteration.\r\n- **Space Complexity:** $O(1)$ — Only constant extra space is used for the pointers.', '2026-11-15 08:22:29', '2026-11-16 06:05:19'),
(42, 374, 'Guess Number Higher or Lower', 'https://leetcode.com/problems/guess-number-higher-or-lower', 'Binary Search', 'Easy', '2026-11-17', '2026-11-17', 'solved', 'uploads/solutions/f5b560d44a1a50166fd7f67210a70cfb.java', 'GuessNumberHigherOrLower.java', '### Intuition\r\nThe search space is an ordered range of integers from `1` to `n`. Since the `guess(num)` API tells us whether our guess is too high, too low, or exact, we can use **Binary Search** to cut the search range in half at every step instead of checking numbers linearly.\r\n\r\n### Approach\r\n1. **Initialize Pointers:** Set `low = 1` and `high = n` to cover the full range of possible numbers.\r\n2. **Binary Search Loop:** While `low <= high`, compute the middle guess using `mid = low + (high - low) / 2` to avoid integer overflow when `n` is large.\r\n3. **Evaluate API Response:** Call `res = guess(mid)` and adjust the search space:\r\n   - If `res == 0`, we found the picked number—return `mid`.\r\n   - If `res == -1`, `mid` is higher than the picked number, so discard the upper half (`high = mid - 1`).\r\n   - If `res == 1`, `mid` is lower than the picked number, so discard the lower half (`low = mid + 1`).\r\n4. **Fallback Return:** Return `-1` outside the loop (though the problem guarantees a valid pick within `[1, n]`).\r\n\r\n### Complexity\r\n- **Time Complexity:** $O(\\log n)$ — The search interval is halved in each iteration.\r\n- **Space Complexity:** $O(1)$ — Only a few constant-space variables are used.', '2026-11-15 09:08:11', '2026-11-18 05:44:22'),
(43, 69, 'Sqrt(x)', 'https://leetcode.com/problems/sqrtx', 'Binary Search', 'Easy', '2026-11-18', '2026-11-18', 'solved', 'uploads/solutions/1f92b66f19b772b3d4bb9d3248c34522.java', 'SqrtX.java', '### Intuition\r\nThe integer square root of a non-negative integer `x` lies within the sorted range `[1, x]`. Because squaring numbers is monotonically increasing, we can apply **Binary Search** to find the largest integer whose square is less than or equal to `x`. To avoid integer overflow when computing `mid * mid` for large values of `x`, we compare `mid` against `x / mid`.\r\n\r\n### Approach\r\n1. **Handle Edge Case:** If `x == 0`, immediately return `0`.\r\n2. **Initialize Pointers:** Set `low = 1`, `high = x`, and `ans = 0` to keep track of the closest valid integer square root.\r\n3. **Binary Search Loop:** While `low <= high`, compute `mid = low + (high - low) / 2` to prevent overflow.\r\n4. **Compare Using Division:**\r\n   - If `mid == x / mid`, we found the exact square root—return `mid`.\r\n   - If `mid > x / mid`, `mid` is too large, so narrow the search to the left half (`high = mid - 1`).\r\n   - If `mid < x / mid`, `mid` is a valid candidate for the rounded-down root. Save `ans = mid` and search the right half for a potentially larger candidate (`low = mid + 1`).\r\n5. **Return Result:** Once the loop ends, return `ans`.\r\n\r\n### Complexity\r\n- **Time Complexity:** $O(\\log x)$ — The search range is halved during every iteration.\r\n- **Space Complexity:** $O(1)$ — Only a few integer variables are allocated.', '2026-11-15 12:49:57', '2026-11-18 06:06:17'),
(44, 33, 'Search in Rotated Sorted Array', 'https://leetcode.com/problems/search-in-rotated-sorted-array', 'Binary Search', 'Medium', '2026-11-19', '2026-11-19', 'solved', 'uploads/solutions/87836d68623c4a7101f50892846474f0.java', 'SearchInRotatedSortedArray.java', '# 33. Search in Rotated Sorted Array\r\n\r\n## Intuition\r\nIn a standard sorted array, we compare `target` with `nums[mid]` to decide which half to eliminate. However, when a sorted array is rotated at an unknown pivot, a single comparison isn\'t enough because the order breaks at the pivot point.\r\n\r\nThe core observation is that **when we divide a rotated sorted array at `mid`, at least one of the two halves (`[low...mid]` or `[mid...high]`) is guaranteed to be strictly sorted**. We can identify which half is sorted, check if `target` lies within its boundaries, and safely discard the other half.\r\n\r\n---\r\n\r\n## Approach\r\n1. **Initialize Pointers:** Set `low = 0` and `high = nums.length - 1`.\r\n2. **Binary Search Loop:** Run a loop while `low <= high`:\r\n   * Compute `mid = low + (high - low) / 2`.\r\n   * If `nums[mid] == target`, return `mid`.\r\n3. **Identify the Sorted Half:**\r\n   * **Case 1: Left half is sorted (`nums[low] <= nums[mid]`)**\r\n     * Check if `target` falls within this sorted range: `nums[low] <= target && target < nums[mid]`.\r\n     * If yes, eliminate the right half by setting `high = mid - 1`.\r\n     * Otherwise, eliminate the left half by setting `low = mid + 1`.\r\n   * **Case 2: Right half is sorted (`nums[low] > nums[mid]`)**\r\n     * Check if `target` falls within this sorted range: `nums[mid] < target && target <= nums[high]`.\r\n     * If yes, eliminate the left half by setting `low = mid + 1`.\r\n     * Otherwise, eliminate the right half by setting `high = mid - 1`.\r\n4. **Target Not Found:** If the loop terminates without finding `target`, return `-1`.\r\n\r\n---\r\n\r\n## Complexity Analysis\r\n- **Time complexity:** $O(\\log n)$ — The search space is halved in every step of the binary search.\r\n- **Space complexity:** $O(1)$ — Only constant extra space is used for pointer variables.\r\n\r\n---', '2026-11-19 20:40:36', '2026-11-19 20:40:36'),
(45, 34, 'Find First and Last Position of Element in Sorted Array', 'https://leetcode.com/problems/find-first-and-last-position-of-element-in-sorted-array', 'Binary Search', 'Medium', '2026-11-20', '2026-11-20', 'solved', 'uploads/solutions/0aa10398dc68e27a6ee835c4e9390fca.java', 'find_first_and_last_position_of_element_in_sorted_array.java', '# Find First and Last Position of Element in Sorted Array (LeetCode 34)\r\n\r\n## Intuition\r\nSince the input array `nums` is already sorted in non-decreasing order, we can find the target boundaries in $O(\\log n)$ time using **Binary Search**. Instead of stopping as soon as we find `target`, we record the index and continue shrinking the search space toward the left (for the first position) or right (for the last position).\r\n\r\n## Approach: Two Binary Searches\r\n1. **Find the Left Bound (`isFirst = true`):**\r\n   - Run standard binary search.\r\n   - Whenever `nums[mid] == target`, save `bound = mid` and move `right = mid - 1` to check if an earlier occurrence exists on the left.\r\n2. **Early Exit Check:**\r\n   - If `first == -1`, `target` does not exist in `nums`. Immediately return `[-1, -1]` without running the second search.\r\n3. **Find the Right Bound (`isFirst = false`):**\r\n   - Run binary search again.\r\n   - Whenever `nums[mid] == target`, save `bound = mid` and move `left = mid + 1` to check if a later occurrence exists on the right.\r\n4. **Return Result:**\r\n   - Return `[first, last]`.\r\n\r\n## Dry Run\r\n**Input:** `nums = [5, 7, 7, 8, 8, 10]`, `target = 8`\r\n- **First Pass (`isFirst = true`):**\r\n  - `mid = 2` (`7 < 8`) $\\rightarrow$ `left = 3`\r\n  - `mid = 4` (`8 == 8`) $\\rightarrow$ `bound = 4`, `right = 3`\r\n  - `mid = 3` (`8 == 8`) $\\rightarrow$ `bound = 3`, `right = 2` (loop ends) $\\rightarrow$ `first = 3`\r\n- **Second Pass (`isFirst = false`):**\r\n  - `mid = 2` (`7 < 8`) $\\rightarrow$ `left = 3`\r\n  - `mid = 4` (`8 == 8`) $\\rightarrow$ `bound = 4`, `left = 5`\r\n  - `mid = 5` (`10 > 8`) $\\rightarrow$ `right = 4` (loop ends) $\\rightarrow$ `last = 4`\r\n- **Output:** `[3, 4]`\r\n\r\n## Complexity Analysis\r\n- **Time Complexity:** $O(\\log n)$ — Two independent binary searches run in $2 \\times O(\\log n)$, which simplifies to $O(\\log n)$.\r\n- **Space Complexity:** $O(1)$ — Only constant extra variables (`left`, `right`, `mid`, `bound`) are used.', '2026-11-21 18:17:37', '2026-11-21 18:17:37'),
(46, 74, 'Search a 2D Matrix', 'https://leetcode.com/problems/search-a-2d-matrix', 'Binary Search', 'Medium', '2026-11-21', '2026-11-21', 'solved', 'uploads/solutions/625c35fdbc403d5b0daaa4fc3dbb9663.java', 'search_a_2d_matrix.java', '# Search a 2D Matrix (LeetCode 74)\r\n\r\n## Intuition\r\nThe matrix has two key properties:\r\n1. Each row is sorted in non-decreasing order.\r\n2. The first integer of each row is greater than the last integer of the previous row.\r\n\r\nBecause of this, if you lay all rows end-to-end, the entire `m x n` grid forms a single sorted 1D array of length `m * n`. Instead of actually allocating extra memory to flatten the matrix, we can run standard **Binary Search** on virtual 1D indices from `0` to `m * n - 1` and translate each `mid` index back into 2D `[row][col]` coordinates on the fly.\r\n\r\n## Approach: Virtual 1D Binary Search\r\n1. **Initialize Bounds:**\r\n   - Let `m` be the number of rows (`matrix.length`) and `n` be the number of columns (`matrix[0].length`).\r\n   - Set `low = 0` and `high = m * n - 1`.\r\n2. **Binary Search Loop (`low <= high`):**\r\n   - Compute `mid = low + (high - low) / 2` to avoid integer overflow.\r\n   - Map the 1D index `mid` to 2D coordinates:\r\n     - **Row:** `mid / n` (number of full rows of size `n` before `mid`)\r\n     - **Column:** `mid % n` (offset inside the current row)\r\n   - Fetch `value = matrix[mid / n][mid % n]`.\r\n3. **Compare and Shrink Search Space:**\r\n   - If `value == target`, return `true`.\r\n   - If `value > target`, discard the right half (`high = mid - 1`).\r\n   - If `value < target`, discard the left half (`low = mid + 1`).\r\n4. **Target Missing:**\r\n   - If the loop terminates without a match, return `false`.\r\n\r\n## Dry Run\r\n**Input:**\r\n```text\r\nmatrix = [\r\n  [1,  3,  5,  7],\r\n  [10, 11, 16, 20],\r\n  [23, 30, 34, 60]\r\n], target = 3\r\n```\r\n- `m = 3`, `n = 4` $\\rightarrow$ `low = 0`, `high = 11`\r\n- **Step 1:** `mid = 5` $\\rightarrow$ `row = 5 / 4 = 1`, `col = 5 % 4 = 1` $\\rightarrow$ `matrix[1][1] = 11` (`11 > 3`) $\\rightarrow$ `high = 4`\r\n- **Step 2:** `mid = 2` $\\rightarrow$ `row = 2 / 4 = 0`, `col = 2 % 4 = 2` $\\rightarrow$ `matrix[0][2] = 5` (`5 > 3`) $\\rightarrow$ `high = 1`\r\n- **Step 3:** `mid = 0` $\\rightarrow$ `row = 0 / 4 = 0`, `col = 0 % 4 = 0` $\\rightarrow$ `matrix[0][0] = 1` (`1 < 3`) $\\rightarrow$ `low = 1`\r\n- **Step 4:** `mid = 1` $\\rightarrow$ `row = 1 / 4 = 0`, `col = 1 % 4 = 1` $\\rightarrow$ `matrix[0][1] = 3` (`3 == 3`) $\\rightarrow$ return `true`\r\n\r\n## Complexity Analysis\r\n- **Time Complexity:** $O(\\log(m \\cdot n))$ — Standard binary search over $m \\times n$ elements halves the search space on each iteration.\r\n- **Space Complexity:** $O(1)$ — No auxiliary array is created; coordinate mapping uses constant extra space.', '2026-11-21 18:19:34', '2026-11-21 18:19:34'),
(47, 81, 'Search in Rotated Sorted Array II', 'https://leetcode.com/problems/search-in-rotated-sorted-array-ii', 'Binary Search', 'Medium', '2026-11-22', '2026-11-22', 'solved', 'uploads/solutions/5b69d34e17029d58c7af46a07238b4b6.java', 'SearchInRotatedSortedArrayII.java', '# 81. Search in Rotated Sorted Array II\r\n\r\n## Problem Overview\r\nGiven a sorted integer array `nums` (which **may contain duplicates**) rotated at an unknown pivot index and an integer `target`, return `true` if `target` exists in `nums`, or `false` otherwise.\r\n\r\n---\r\n\r\n## Core Intuition\r\nIn a standard rotated sorted array with **distinct** elements, at least one half of the array (`[low..mid]` or `[mid..high]`) is always strictly sorted. Comparing `nums[low]` with `nums[mid]` tells us which half is sorted so we can discard the other half.\r\n\r\n### The Duplicate Edge Case\r\nWhen **duplicates** are allowed, a single condition breaks that guarantee:\r\n```text\r\nnums[low] == nums[mid] == nums[high]\r\n```\r\nFor example, consider `nums = [1, 0, 1, 1, 1]` with `target = 0`:\r\n* `low = 0`, `mid = 2`, `high = 4` $\\rightarrow$ `nums[0] = 1`, `nums[2] = 1`, `nums[4] = 1`.\r\n* Because all three boundary values are equal, it is impossible to tell whether the pivot (`0`) lies in the left half or the right half.\r\n\r\n**How to resolve it:**\r\nSince we already checked `nums[mid] != target`, neither `nums[low]` nor `nums[high]` can be the target. We can safely shrink the search space from both ends (`low++`, `high--`) until the duplicate ambiguity clears.\r\n\r\n---\r\n\r\n## Step-by-Step Approach\r\n1. **Initialize Pointers:** Set `low = 0` and `high = nums.length - 1`.\r\n2. **Binary Search Loop:** While `low <= high`:\r\n   * Calculate `mid = low + (high - low) / 2`.\r\n   * **Target Found:** If `nums[mid] == target`, return `true`.\r\n   * **Handle Ambiguous Duplicates:** If `nums[low] == nums[mid] && nums[mid] == nums[high]`, increment `low++`, decrement `high--`, and `continue`.\r\n   * **Left Half is Sorted (`nums[low] <= nums[mid]`):**\r\n     * If `target` lies within `[nums[low], nums[mid])`, search left (`high = mid - 1`).\r\n     * Otherwise, search right (`low = mid + 1`).\r\n   * **Right Half is Sorted (`nums[low] > nums[mid]`):**\r\n     * If `target` lies within `(nums[mid], nums[high]]`, search right (`low = mid + 1`).\r\n     * Otherwise, search left (`high = mid - 1`).\r\n3. **Not Found:** Return `false` if the loop terminates without finding `target`.\r\n\r\n---\r\n\r\n## Complexity Analysis\r\n* **Time Complexity:**\r\n  * **Average Case:** $O(\\log n)$ — halves the search space each iteration when duplicates do not block boundary checks.\r\n  * **Worst Case:** $O(n)$ — occurs when almost all elements are identical (e.g., `[1, 1, 1, 1, 1]`, `target = 2`), forcing `low++` and `high--` to shrink linearly.\r\n* **Space Complexity:** $O(1)$ — uses only constant pointer variables (`low`, `mid`, `high`).', '2026-11-22 09:11:24', '2026-11-22 09:11:24'),
(48, 153, 'Find Minimum in Rotated Sorted Array', 'https://leetcode.com/problems/find-minimum-in-rotated-sorted-array', 'Binary Search', 'Medium', '2026-11-23', '2026-11-23', 'solved', 'uploads/solutions/0334ff73c4b25a4d465ef31da915f995.java', 'find_minimum_in_rotated_sorted_array.java', '# 153. Find Minimum in Rotated Sorted Array\r\n\r\n## Problem Overview\r\nGiven a sorted array of **unique** integers `nums` rotated between `1` and `n` times, return the **minimum element** of the array in \\(O(\\log n)\\) time.\r\n\r\n---\r\n\r\n## Core Intuition\r\nIn a rotated sorted array with distinct elements, the array consists of two sorted subarrays separated by a sudden drop (the **minimum element**):\r\n```text\r\n[4, 5, 6, 7, 0, 1, 2]\r\n ^--------^  ^-----^\r\n Left part   Right part (starts with minimum)\r\n```\r\n\r\n### Why Compare `nums[mid]` with `nums[high]` (Not `nums[low]`)?\r\n* Comparing `nums[mid]` with `nums[low]` fails when the array is **not rotated** (e.g., `[11, 13, 15, 17]`), because `nums[low] < nums[mid]` holds true both in a fully sorted array and in the left half of a rotated array.\r\n* Comparing `nums[mid]` with **`nums[high]`** cleanly isolates where the drop occurs:\r\n  1. **`nums[mid] > nums[high]`:** The array drops after `mid`, so the minimum must be strictly to the **right** (`low = mid + 1`).\r\n  2. **`nums[mid] < nums[high]`:** The segment `[mid..high]` is strictly increasing, meaning the minimum is either **`mid` itself** or to its **left** (`high = mid`).\r\n\r\n### Why `high = mid` Instead of `mid - 1`?\r\nWhen `nums[mid] < nums[high]`, `nums[mid]` could be the minimum element itself (for example, in `[4, 5, 1, 2, 3]`, `mid` lands directly on `1`). Setting `high = mid - 1` would discard the answer, whereas `high = mid` keeps it in the search space. Because `mid` always rounds down toward `low`, `high = mid` never causes an infinite loop when `low < high`.\r\n\r\n---\r\n\r\n## Step-by-Step Approach\r\n1. **Initialize Pointers:** Set `low = 0` and `high = nums.length - 1`.\r\n2. **Binary Search Loop:** Run while `low < high`:\r\n   * Compute `mid = low + ((high - low) >>> 1)`.\r\n   * **Minimum is to the right (`nums[mid] > nums[high]`):** Move `low = mid + 1`.\r\n   * **Minimum is at `mid` or to the left (`nums[mid] <= nums[high]`):** Move `high = mid`.\r\n3. **Return Result:** When `low == high`, both pointers converge on the single minimum element—return `nums[low]`.\r\n\r\n---\r\n\r\n## Quick Dry Run\r\n**Input:** `nums = [4, 5, 1, 2, 3]`\r\n\r\n| Step | `low` | `high` | `mid` | `nums[mid]` vs `nums[high]` | Action |\r\n| :--- | :---: | :---: | :---: | :--- | :--- |\r\n| **1** | `0` | `4` | `2` | `1 < 3` (True) | `high = 2` |\r\n| **2** | `0` | `2` | `1` | `5 > 1` (True) | `low = 2` |\r\n| **3** | `2` | `2` | — | Loop ends (`low == high`) | Return `nums[2] = 1` |\r\n\r\n---\r\n\r\n## Complexity Analysis\r\n* **Time Complexity:** $O(\\log n)$ — the search window shrinks by half on every iteration.\r\n* **Space Complexity:** $O(1)$ — uses only constant pointer variables (`low`, `mid`, `high`).', '2026-11-22 09:42:27', '2026-11-23 09:55:44'),
(49, 162, 'Find Peak Element', 'https://leetcode.com/problems/find-peak-element', 'Binary Search', 'Medium', '2026-11-24', '2026-11-24', 'solved', 'uploads/solutions/a21168f0896985913a5c96d3dc9506c5.java', 'FindPeakElement.java', '# 162. Find Peak Element\r\n\r\n## Problem Statement\r\nA peak element is an element that is strictly greater than its neighbors. Given a **0-indexed** integer array `nums`, find a peak element and return its index. If the array contains multiple peaks, return the index to **any of the peaks**.\r\n- Assume `nums[-1] = nums[n] = -∞`.\r\n- Must run in $O(\\log n)$ time.\r\n\r\n## Intuition (Binary Search on Slope)\r\nEven though the array is unsorted, we can use binary search by checking the **slope** between `mid` and `mid + 1`:\r\n1. **Rising Slope (`nums[mid] < nums[mid + 1]`):** The numbers are going up to the right. Because the right boundary drops to $-\\infty$, a peak is guaranteed to exist on the right side (`low = mid + 1`).\r\n2. **Falling Slope (`nums[mid] > nums[mid + 1]`):** The numbers are going down after `mid`. Because the left boundary drops to $-\\infty$, either `mid` itself is a peak or one exists to its left (`high = mid`).\r\n\r\n## Key Implementation Details\r\n- **Loop Condition (`low < high`):** Stops when `low == high`, converging on a single peak index.\r\n- **No Out-of-Bounds:** Since `low < high`, `mid` is always $\\le \\text{nums.length} - 2$, making `nums[mid + 1]` always safe to access.\r\n- **Overflow Prevention:** `mid = low + (high - low) / 2`.\r\n\r\n## Complexity Analysis\r\n- **Time Complexity:** $O(\\log n)$ — Search space is halved in every step.\r\n- **Space Complexity:** $O(1)$ — Only two pointer variables (`low` and `high`) are used.', '2026-11-24 07:34:27', '2026-11-24 07:34:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dsa_questions`
--
ALTER TABLE `dsa_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_scheduled_date` (`scheduled_date`),
  ADD KEY `idx_solved_date` (`solved_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_topic` (`topic`),
  ADD KEY `idx_difficulty` (`difficulty`),
  ADD KEY `idx_leetcode_number` (`leetcode_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dsa_questions`
--
ALTER TABLE `dsa_questions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;
--
-- Database: `skillconnect`
--
CREATE DATABASE IF NOT EXISTS `skillconnect` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `skillconnect`;

-- --------------------------------------------------------

--
-- Table structure for table `mentorships`
--

CREATE TABLE `mentorships` (
  `request_id` int NOT NULL,
  `trainer_id` int NOT NULL,
  `trainee_id` int NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mentorships`
--

INSERT INTO `mentorships` (`request_id`, `trainer_id`, `trainee_id`, `status`, `created_at`) VALUES
(29, 48, 59, 'accepted', '2026-11-28 05:30:00'),
(30, 48, 60, 'accepted', '2026-11-29 04:30:00'),
(31, 48, 61, 'accepted', '2026-11-29 06:30:00'),
(32, 48, 62, 'accepted', '2026-11-30 04:00:00'),
(33, 48, 63, 'pending', '2026-12-01 08:30:00'),
(34, 48, 64, 'pending', '2026-12-01 10:30:00'),
(35, 48, 65, 'rejected', '2026-11-27 09:30:00'),
(36, 49, 59, 'accepted', '2026-11-28 06:30:00'),
(37, 49, 60, 'accepted', '2026-11-29 03:30:00'),
(38, 49, 61, 'accepted', '2026-11-29 08:30:00'),
(39, 49, 62, 'accepted', '2026-11-30 05:30:00'),
(40, 49, 63, 'accepted', '2026-11-30 09:30:00'),
(41, 49, 64, 'pending', '2026-12-01 09:30:00'),
(42, 49, 65, 'pending', '2026-12-01 12:30:00'),
(43, 49, 66, 'rejected', '2026-11-27 12:30:00'),
(44, 50, 60, 'accepted', '2026-11-28 08:30:00'),
(45, 50, 61, 'accepted', '2026-11-29 05:30:00'),
(46, 50, 62, 'accepted', '2026-11-29 10:30:00'),
(47, 50, 63, 'accepted', '2026-11-30 04:30:00'),
(48, 50, 64, 'accepted', '2026-11-30 10:30:00'),
(49, 50, 65, 'pending', '2026-12-01 11:30:00'),
(50, 50, 66, 'pending', '2026-12-01 13:30:00'),
(51, 50, 67, 'rejected', '2026-11-27 14:30:00'),
(53, 51, 65, 'accepted', '2026-11-30 06:30:00'),
(54, 51, 66, 'accepted', '2026-12-01 04:30:00'),
(55, 51, 67, 'rejected', '2026-12-01 14:30:00'),
(56, 51, 59, 'rejected', '2026-11-28 10:30:00'),
(57, 52, 64, 'accepted', '2026-11-29 11:30:00'),
(58, 52, 66, 'accepted', '2026-11-30 08:30:00'),
(59, 52, 67, 'accepted', '2026-12-01 05:30:00'),
(61, 52, 60, 'rejected', '2026-11-28 11:30:00'),
(62, 53, 62, 'accepted', '2026-11-30 12:30:00'),
(63, 53, 61, 'pending', '2026-12-01 16:00:00'),
(64, 53, 63, 'rejected', '2026-11-28 13:30:00'),
(65, 54, 63, 'accepted', '2026-11-30 13:30:00'),
(66, 54, 59, 'pending', '2026-12-01 16:30:00'),
(67, 54, 64, 'rejected', '2026-11-29 04:00:00'),
(68, 55, 65, 'accepted', '2026-11-30 14:30:00'),
(69, 55, 60, 'pending', '2026-12-01 17:00:00'),
(71, 56, 66, 'accepted', '2026-12-01 03:30:00'),
(72, 56, 62, 'pending', '2026-12-01 17:30:00'),
(73, 56, 61, 'rejected', '2026-11-29 06:00:00'),
(74, 57, 67, 'accepted', '2026-12-01 05:00:00'),
(75, 57, 63, 'pending', '2026-12-01 19:30:00'),
(76, 57, 62, 'rejected', '2026-11-29 07:00:00'),
(81, 51, 79, 'accepted', '2026-12-02 09:00:25');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` bigint UNSIGNED NOT NULL,
  `recipient_user_id` int NOT NULL,
  `sender_user_id` int DEFAULT NULL,
  `request_id` int DEFAULT NULL,
  `notification_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `recipient_user_id`, `sender_user_id`, `request_id`, `notification_type`, `message`, `is_read`, `created_at`) VALUES
(47, 59, NULL, 29, 'mentorship_accepted', 'Aman Dhattarwal accepted your mentorship request.', 1, '2026-11-28 05:30:00'),
(48, 60, NULL, 30, 'mentorship_accepted', 'Aman Dhattarwal accepted your mentorship request.', 1, '2026-11-29 04:30:00'),
(49, 61, NULL, 31, 'mentorship_accepted', 'Aman Dhattarwal accepted your mentorship request.', 1, '2026-11-29 06:30:00'),
(50, 62, NULL, 32, 'mentorship_accepted', 'Aman Dhattarwal accepted your mentorship request.', 1, '2026-11-30 04:00:00'),
(51, 48, NULL, 33, 'mentorship_request', 'Kavya Kulkarni requested your mentorship.', 0, '2026-12-01 08:30:00'),
(52, 48, NULL, 34, 'mentorship_request', 'Aditya Chatterjee requested your mentorship.', 0, '2026-12-01 10:30:00'),
(53, 65, NULL, 35, 'mentorship_rejected', 'Aman Dhattarwal rejected your mentorship request.', 1, '2026-11-27 09:30:00'),
(54, 59, NULL, 36, 'mentorship_accepted', 'Haris Ali Khan accepted your mentorship request.', 1, '2026-11-28 06:30:00'),
(55, 60, NULL, 37, 'mentorship_accepted', 'Haris Ali Khan accepted your mentorship request.', 1, '2026-11-29 03:30:00'),
(56, 61, NULL, 38, 'mentorship_accepted', 'Haris Ali Khan accepted your mentorship request.', 1, '2026-11-29 08:30:00'),
(57, 62, NULL, 39, 'mentorship_accepted', 'Haris Ali Khan accepted your mentorship request.', 1, '2026-11-30 05:30:00'),
(58, 63, NULL, 40, 'mentorship_accepted', 'Haris Ali Khan accepted your mentorship request.', 1, '2026-11-30 09:30:00'),
(59, 49, NULL, 41, 'mentorship_request', 'Aditya Chatterjee requested your mentorship.', 0, '2026-12-01 09:30:00'),
(60, 49, NULL, 42, 'mentorship_request', 'Sneha Patel requested your mentorship.', 0, '2026-12-01 12:30:00'),
(61, 66, NULL, 43, 'mentorship_rejected', 'Haris Ali Khan rejected your mentorship request.', 1, '2026-11-27 12:30:00'),
(62, 60, NULL, 44, 'mentorship_accepted', 'Akshay Saini accepted your mentorship request.', 1, '2026-11-28 08:30:00'),
(63, 61, NULL, 45, 'mentorship_accepted', 'Akshay Saini accepted your mentorship request.', 1, '2026-11-29 05:30:00'),
(64, 62, NULL, 46, 'mentorship_accepted', 'Akshay Saini accepted your mentorship request.', 1, '2026-11-29 10:30:00'),
(65, 63, NULL, 47, 'mentorship_accepted', 'Akshay Saini accepted your mentorship request.', 1, '2026-11-30 04:30:00'),
(66, 64, NULL, 48, 'mentorship_accepted', 'Akshay Saini accepted your mentorship request.', 1, '2026-11-30 10:30:00'),
(67, 50, NULL, 49, 'mentorship_request', 'Sneha Patel requested your mentorship.', 0, '2026-12-01 11:30:00'),
(68, 50, NULL, 50, 'mentorship_request', 'Vikramaditya Joshi requested your mentorship.', 0, '2026-12-01 13:30:00'),
(69, 67, NULL, 51, 'mentorship_rejected', 'Akshay Saini rejected your mentorship request.', 1, '2026-11-27 14:30:00'),
(71, 65, NULL, 53, 'mentorship_accepted', 'Raj Vikramaditya accepted your mentorship request.', 1, '2026-11-30 06:30:00'),
(72, 66, NULL, 54, 'mentorship_accepted', 'Raj Vikramaditya accepted your mentorship request.', 1, '2026-12-01 04:30:00'),
(73, 51, NULL, 55, 'mentorship_request', 'Ishita Sengupta requested your mentorship.', 0, '2026-12-01 14:30:00'),
(74, 59, NULL, 56, 'mentorship_rejected', 'Raj Vikramaditya rejected your mentorship request.', 1, '2026-11-28 10:30:00'),
(75, 64, NULL, 57, 'mentorship_accepted', 'Kunal Kushwaha accepted your mentorship request.', 1, '2026-11-29 11:30:00'),
(76, 66, NULL, 58, 'mentorship_accepted', 'Kunal Kushwaha accepted your mentorship request.', 1, '2026-11-30 08:30:00'),
(77, 67, NULL, 59, 'mentorship_accepted', 'Kunal Kushwaha accepted your mentorship request.', 1, '2026-12-01 05:30:00'),
(79, 60, NULL, 61, 'mentorship_rejected', 'Kunal Kushwaha rejected your mentorship request.', 1, '2026-11-28 11:30:00'),
(80, 62, NULL, 62, 'mentorship_accepted', 'Love Babbar accepted your mentorship request.', 1, '2026-11-30 12:30:00'),
(81, 53, NULL, 63, 'mentorship_request', 'Priya Nair requested your mentorship.', 0, '2026-12-01 16:00:00'),
(82, 63, NULL, 64, 'mentorship_rejected', 'Love Babbar rejected your mentorship request.', 1, '2026-11-28 13:30:00'),
(83, 63, NULL, 65, 'mentorship_accepted', 'Shradha Khapra accepted your mentorship request.', 1, '2026-11-30 13:30:00'),
(84, 54, NULL, 66, 'mentorship_request', 'Ananya Iyer requested your mentorship.', 0, '2026-12-01 16:30:00'),
(85, 64, NULL, 67, 'mentorship_rejected', 'Shradha Khapra rejected your mentorship request.', 1, '2026-11-29 04:00:00'),
(86, 65, NULL, 68, 'mentorship_accepted', 'Harkirat Singh accepted your mentorship request.', 1, '2026-11-30 14:30:00'),
(87, 55, NULL, 69, 'mentorship_request', 'Rohan Deshmukh requested your mentorship.', 0, '2026-12-01 17:00:00'),
(89, 66, NULL, 71, 'mentorship_accepted', 'Hitesh Choudhary accepted your mentorship request.', 1, '2026-12-01 03:30:00'),
(90, 56, NULL, 72, 'mentorship_request', 'Siddharth Verma requested your mentorship.', 0, '2026-12-01 17:30:00'),
(91, 61, NULL, 73, 'mentorship_rejected', 'Hitesh Choudhary rejected your mentorship request.', 1, '2026-11-29 06:00:00'),
(92, 67, NULL, 74, 'mentorship_accepted', 'Tanay Pratap accepted your mentorship request.', 1, '2026-12-01 05:00:00'),
(93, 57, NULL, 75, 'mentorship_request', 'Kavya Kulkarni requested your mentorship.', 0, '2026-12-01 19:30:00'),
(94, 62, NULL, 76, 'mentorship_rejected', 'Tanay Pratap rejected your mentorship request.', 1, '2026-11-29 07:00:00'),
(97, 49, 59, NULL, 'message', 'Hello Harry sir, I am working on my Python data analysis project.', 1, '2026-12-01 14:30:00'),
(98, 59, 49, NULL, 'message', 'Great Ananya! Keep practicing clean Python functions and Pandas workflows.', 0, '2026-12-01 14:40:00'),
(99, 50, 60, NULL, 'message', 'Hi Akshay sir, could you suggest how to master React hooks deeply?', 0, '2026-12-01 15:30:00'),
(100, 60, 50, NULL, 'message', 'Sure Rohan! Build custom hooks from scratch and understand reconciliation first.', 0, '2026-12-01 15:42:00'),
(104, 63, 49, NULL, 'message', 'hi', 0, '2026-12-02 07:46:46'),
(110, 51, NULL, 81, 'mentorship_request', 'Tia Das requested your mentorship.', 0, '2026-12-02 09:00:25'),
(111, 67, NULL, 55, 'mentorship_rejected', 'Raj Vikramaditya rejected your mentorship request.', 0, '2026-12-02 09:02:57'),
(112, 79, NULL, 81, 'mentorship_accepted', 'Raj Vikramaditya accepted your mentorship request.', 0, '2026-12-02 09:03:01'),
(113, 79, 51, NULL, 'message', 'hi', 0, '2026-12-02 09:03:24');

-- --------------------------------------------------------

--
-- Table structure for table `saved_trainers`
--

CREATE TABLE `saved_trainers` (
  `save_id` int NOT NULL,
  `user_id` int NOT NULL,
  `trainer_id` int NOT NULL,
  `saved_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `saved_trainers`
--

INSERT INTO `saved_trainers` (`save_id`, `user_id`, `trainer_id`, `saved_at`) VALUES
(29, 59, 49, '2026-12-01 12:30:00'),
(30, 59, 48, '2026-12-01 12:30:00'),
(31, 60, 50, '2026-12-01 12:30:00'),
(32, 60, 55, '2026-12-01 12:30:00'),
(33, 61, 48, '2026-12-01 12:30:00'),
(34, 61, 54, '2026-12-01 12:30:00'),
(35, 62, 51, '2026-12-01 12:30:00'),
(36, 62, 53, '2026-12-01 12:30:00'),
(37, 63, 49, '2026-12-01 12:30:00'),
(38, 63, 54, '2026-12-01 12:30:00'),
(39, 64, 52, '2026-12-01 12:30:00'),
(40, 64, 56, '2026-12-01 12:30:00'),
(41, 65, 50, '2026-12-01 12:30:00'),
(42, 65, 55, '2026-12-01 12:30:00'),
(43, 66, 51, '2026-12-01 12:30:00'),
(44, 66, 52, '2026-12-01 12:30:00'),
(45, 67, 52, '2026-12-01 12:30:00'),
(46, 67, 57, '2026-12-01 12:30:00'),
(51, 79, 51, '2026-12-02 08:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `skill_id` int NOT NULL,
  `skill_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`skill_id`, `skill_name`) VALUES
(53, 'AI Engineering'),
(38, 'Amazon Web Services'),
(23, 'Backend Development'),
(60, 'Blockchain'),
(1, 'C'),
(9, 'C#'),
(2, 'C++'),
(43, 'CI/CD'),
(37, 'Cloud Computing'),
(13, 'Computer Architecture'),
(15, 'Computer Networks'),
(49, 'Computer Vision'),
(57, 'Cryptography'),
(29, 'CSS'),
(54, 'Cybersecurity'),
(44, 'Data Analysis'),
(45, 'Data Science'),
(11, 'Data Structures & Algorithms'),
(16, 'Database Management'),
(47, 'Deep Learning'),
(64, 'Devops'),
(18, 'Discrete Mathematics'),
(58, 'Distributed Systems'),
(41, 'Docker'),
(62, 'Embedded Systems'),
(55, 'Ethical Hacking'),
(22, 'Frontend Development'),
(24, 'Full Stack Development'),
(50, 'Generative AI'),
(26, 'Git & GitHub'),
(7, 'Go'),
(40, 'Google Cloud'),
(28, 'HTML'),
(61, 'Internet of Things'),
(3, 'Java'),
(5, 'JavaScript'),
(42, 'Kubernetes'),
(51, 'Large Language Models'),
(27, 'Linux'),
(46, 'Machine Learning'),
(39, 'Microsoft Azure'),
(52, 'MLOps'),
(35, 'MongoDB'),
(33, 'MySQL'),
(48, 'Natural Language Processing'),
(56, 'Network Security'),
(32, 'Next.js'),
(31, 'Node.js'),
(12, 'Object-Oriented Programming'),
(65, 'Open Source'),
(14, 'Operating Systems'),
(59, 'Parallel Computing'),
(10, 'PHP'),
(34, 'PostgreSQL'),
(4, 'Python'),
(63, 'Quantum Computing'),
(30, 'React'),
(36, 'Redis'),
(25, 'REST API Development'),
(8, 'Rust'),
(19, 'Software Engineering'),
(17, 'SQL'),
(20, 'System Design'),
(6, 'TypeScript'),
(21, 'Web Development');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT 'default.jpg',
  `bio` text,
  `exp_level` enum('Beginner','Intermediate','Expert') DEFAULT NULL,
  `role` enum('trainee','trainer') NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer_hash` varchar(255) DEFAULT NULL,
  `onboarding_completed` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password_hash`, `profile_photo`, `bio`, `exp_level`, `role`, `is_admin`, `created_at`, `security_question`, `security_answer_hash`, `onboarding_completed`, `last_login`) VALUES
(8, 'SkillConnect Admin', 'skillconnect.admin@gmail.com', '$2y$10$/WnpxIWodOPgBJHVyc2LUuk7Qn4j9i9HNpCNBeqkpLwVtFmK3/q56', 'default.jpg', NULL, NULL, 'trainer', 1, '2026-10-11 20:04:02', NULL, NULL, 1, '2026-12-02 09:10:16'),
(48, 'Aman Dhattarwal', 'aman.dhattarwal@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_48_6b0f571da6dd96.78862970.jpg', 'Founder of Apna College and educator passionate about helping college students master Java, core OOP principles, and full-stack web development. Focused on structured placement roadmaps, practical project building, and helping beginners gain confidence for top software engineering interviews across India.', 'Expert', 'trainer', 0, '2026-12-01 22:10:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-02 06:15:36'),
(49, 'Haris Ali Khan', 'codewithharry@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_49_6b0f578e5e4f03.17700810.jpg', 'Creator of CodeWithHarry and programming instructor known for project-driven Python, HTML, and CSS tutorials for complete beginners. Dedicated to breaking down complex coding fundamentals into simple, practical steps so aspiring student developers can build real-world applications from scratch with clarity.', 'Expert', 'trainer', 0, '2026-12-01 21:45:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-02 08:31:10'),
(50, 'Akshay Saini', 'akshay.saini@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_50_6b0f57ee01c9d8.45467543.jpg', 'Founder of NamasteDev and former Uber engineer specializing in deep JavaScript internals, React architecture, and modern frontend engineering. Loves mentoring developers on how browsers work under the hood, writing clean component logic, and preparing thoroughly for frontend product-company interviews.', 'Expert', 'trainer', 0, '2026-12-01 21:20:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:26:33'),
(51, 'Raj Vikramaditya', 'raj.striver@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_51_6b0f582d42ca99.71842554.jpg', 'Creator of takeUforward and the A2Z DSA sheet, former Google and Media.net engineer. Mentors aspiring programmers in C++, algorithmic problem solving, and scalable system design, guiding thousands of students toward cracking competitive coding rounds and top software engineering roles.', 'Expert', 'trainer', 0, '2026-12-01 15:50:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-02 09:02:04'),
(52, 'Kunal Kushwaha', 'kunal.kushwaha@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_52_6b0f587c21d9d9.64134216.jpg', 'Developer advocate, CNCF ambassador, and founder of WeMakeDevs. Passionate about mentoring students in Docker containers, Kubernetes orchestration, DevOps workflows, and impactful open-source contributions, helping learners build production-grade cloud native projects and collaborate in global tech communities.', 'Expert', 'trainer', 0, '2026-12-01 12:40:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:29:48'),
(53, 'Love Babbar', 'love.babbar@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_53_6b0f58be181f72.47916066.jpg', 'Founder of CodeHelp and former Amazon software engineer known for structured DSA sheets and CS core fundamentals. Focuses on C++, algorithm patterns, operating systems internals, and consistent problem-solving habits that prepare engineering undergraduates for technical campus placements.', 'Expert', 'trainer', 0, '2026-11-30 14:00:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:30:35'),
(54, 'Shradha Khapra', 'shradha.khapra@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_54_6b0f58f6c0edb8.56858399.jpg', 'Co-founder of Apna College and former Microsoft software engineer dedicated to making computer science approachable for students from every background. Mentors learners in relational database management, SQL querying, and Git collaboration workflows for clean academic and industry software projects.', 'Intermediate', 'trainer', 0, '2026-11-30 09:15:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:31:33'),
(55, 'Harkirat Singh', 'harkirat.singh@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_55_6b0f595a48a289.58097201.webp', 'Open-source builder and cohort instructor experienced in high-throughput distributed backends and remote engineering work. Guides developers through TypeScript type safety, Node.js APIs, and scalable backend architecture, encouraging trainees to ship real production repositories and contribute to open source.', 'Expert', 'trainer', 0, '2026-11-29 10:30:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:32:55'),
(56, 'Hitesh Choudhary', 'hitesh.choudhary@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_56_6b0f599d77eb01.81868131.jpg', 'Educator and founder of Chai aur Code with over a decade of teaching software engineering across web and cloud stacks. Enjoys mentoring learners on Go backend services, Linux server administration, and practical cloud deployment habits over relaxed, hands-on coding sessions.', 'Intermediate', 'trainer', 0, '2026-11-28 09:50:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:34:42'),
(57, 'Tanay Pratap', 'tanay.pratap@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_57_6b0f59dbbe7136.28312199.jpg', 'Software architect and mentor behind NeoG Camp focused on portfolio-driven full-stack web engineering. Helps early-career learners build clean Next.js interfaces, design reliable REST APIs, and turn classroom concepts into deployed projects that demonstrate real engineering ownership to recruiters.', 'Beginner', 'trainer', 0, '2026-11-26 06:00:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:35:42'),
(59, 'Ananya Iyer', 'ananya.iyer@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_59_6b0f5a6dcc8ba0.07673263.jpg', 'Engineering student from Chennai exploring applied artificial intelligence and data storytelling. Actively building Python scripts, exploratory data analysis notebooks, and foundational machine learning models while looking for experienced trainers to review my code structure and project roadmap.', NULL, 'trainee', 0, '2026-12-01 21:30:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:37:35'),
(60, 'Rohan Deshmukh', 'rohan.deshmukh@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_60_6b0f5ad0d11a47.29310958.jpg', 'Final-year IT student in Mumbai who loves crafting responsive, accessible web interfaces. Currently sharpening modern JavaScript fundamentals, CSS layouts, and React state management, and eager to learn real-world frontend architecture patterns and debugging tips from industry trainers.', NULL, 'trainee', 0, '2026-12-01 20:40:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:38:43'),
(61, 'Priya Nair', 'priya.nair@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_61_6b0f5b14cda4d5.18024968.jpg', 'B.Tech student from Kochi working toward becoming a reliable full-stack developer. Spending my evenings learning Java fundamentals, dynamic web development workflows, and MySQL schema design while seeking practical code feedback and structured project guidance from senior trainers.', NULL, 'trainee', 0, '2026-12-01 16:45:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:40:59'),
(62, 'Siddharth Verma', 'siddharth.verma@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_62_6b0f5b6cf0e703.40101933.jpg', 'Competitive programming enthusiast from Lucknow aiming to crack product-based engineering roles. Practicing C++ STL, graph algorithms, and introductory system design concepts every day, and hoping to connect with trainers who can guide my mock interviews and architecture thinking.', NULL, 'trainee', 0, '2026-12-01 14:15:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:42:25'),
(63, 'Kavya Kulkarni', 'kavya.kulkarni@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_63_6b0f5bbed63d07.74738729.jpg', 'Computer engineering sophomore from Bengaluru curious about turning raw datasets into actionable insights. Currently learning Python data libraries, statistical reasoning, and complex SQL joins, and looking forward to mentorship on building end-to-end data science portfolio projects.', NULL, 'trainee', 0, '2026-12-01 11:00:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:43:48'),
(64, 'Aditya Chatterjee', 'aditya.chatterjee@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_64_6b0f5bf4bfe941.06818930.jpg', 'Undergraduate developer from Kolkata fascinated by cloud infrastructure and developer tooling. Experimenting with Linux shell scripting, containerizing web apps using Docker, and learning Kubernetes basics while seeking mentorship on DevOps best practices and open-source workflows.', NULL, 'trainee', 0, '2026-11-30 11:45:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:44:40'),
(65, 'Sneha Patel', 'sneha.patel@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_65_6b0f5c47af0d51.38402831.jpg', 'Frontend-focused student developer from Ahmedabad building fast single-page and server-rendered web apps. Learning strict TypeScript patterns, React hooks, and Next.js routing, and hoping to get guidance on writing maintainable component libraries and clean production code.', NULL, 'trainee', 0, '2026-11-29 13:40:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:45:58'),
(66, 'Vikramaditya Joshi', 'vikram.joshi@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_66_6b0f5ca7284de4.45603931.jpg', 'Third-year software engineering student from Jaipur interested in API design and database performance. Building Express and Node.js services backed by MongoDB, and looking for an experienced trainer to help improve error handling, authentication security, and backend testing.', NULL, 'trainee', 0, '2026-11-28 13:10:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:47:07'),
(67, 'Ishita Sengupta', 'ishita.sengupta@gmail.com', '$2y$10$Y1KthjFWISaw3giF9y0gkevcej9dpeKmbEXMuhc5Oybblqlq004vC', 'user_67_6b0f5d15e2b1b6.64076832.jpg', 'Second-year CS student from Bankura passionate about clean software engineering practices and collaborative coding. Learning object-oriented Java, Git branching workflows, and modular project design while looking for patient trainers to review my early open-source pull requests.', NULL, 'trainee', 0, '2026-11-27 08:50:00', 'city', '$2y$10$gKW/JYKwPF2bEaTeqbHel.blwSuRe9cWTyamRsk.QfepBg9gcQcFa', 1, '2026-12-01 23:48:40'),
(79, 'Tia Das', 'tia@gmail.com', '$2y$10$2CChDM/eKg4caEsbzEyYI.fbb.9hPvYh1qPlYN63Tsd.Cr9dOdLsu', 'default.jpg', 'I am a third year student . I am interested in learning Python.', NULL, 'trainee', 0, '2026-12-02 08:55:46', 'city', '$2y$10$W59lg97YakiqitEhjc5IZOHl/YClzlniAfVbumoc2pp8x6cSkiEQS', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_skills`
--

CREATE TABLE `user_skills` (
  `user_id` int NOT NULL,
  `skill_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_skills`
--

INSERT INTO `user_skills` (`user_id`, `skill_id`) VALUES
(51, 2),
(53, 2),
(62, 2),
(79, 2),
(48, 3),
(61, 3),
(67, 3),
(49, 4),
(59, 4),
(63, 4),
(50, 5),
(60, 5),
(55, 6),
(65, 6),
(56, 7),
(51, 11),
(53, 11),
(62, 11),
(48, 12),
(53, 14),
(54, 16),
(54, 17),
(63, 17),
(67, 19),
(51, 20),
(62, 20),
(48, 21),
(61, 21),
(50, 22),
(55, 23),
(66, 23),
(57, 24),
(57, 25),
(54, 26),
(67, 26),
(56, 27),
(64, 27),
(49, 28),
(49, 29),
(60, 29),
(50, 30),
(60, 30),
(65, 30),
(55, 31),
(66, 31),
(57, 32),
(65, 32),
(61, 33),
(66, 35),
(56, 37),
(52, 41),
(64, 41),
(52, 42),
(64, 42),
(59, 44),
(63, 45),
(59, 46),
(52, 65);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mentorships`
--
ALTER TABLE `mentorships`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `idx_mentorships_status` (`status`),
  ADD KEY `idx_mentorships_trainer_status` (`trainer_id`,`status`),
  ADD KEY `idx_mentorships_trainee_status` (`trainee_id`,`status`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_recipient_read_created` (`recipient_user_id`,`is_read`,`created_at`),
  ADD KEY `idx_notifications_request_id` (`request_id`),
  ADD KEY `idx_notifications_sender` (`sender_user_id`),
  ADD KEY `idx_notifications_conversation` (`notification_type`,`sender_user_id`,`recipient_user_id`,`created_at`),
  ADD KEY `idx_notifications_type_recipient` (`notification_type`,`recipient_user_id`,`is_read`);

--
-- Indexes for table `saved_trainers`
--
ALTER TABLE `saved_trainers`
  ADD PRIMARY KEY (`save_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`trainer_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD UNIQUE KEY `skill_name` (`skill_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_is_admin` (`is_admin`),
  ADD KEY `idx_users_onboarding` (`onboarding_completed`);

--
-- Indexes for table `user_skills`
--
ALTER TABLE `user_skills`
  ADD PRIMARY KEY (`user_id`,`skill_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mentorships`
--
ALTER TABLE `mentorships`
  MODIFY `request_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `saved_trainers`
--
ALTER TABLE `saved_trainers`
  MODIFY `save_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mentorships`
--
ALTER TABLE `mentorships`
  ADD CONSTRAINT `mentorships_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mentorships_ibfk_2` FOREIGN KEY (`trainee_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_recipient` FOREIGN KEY (`recipient_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notifications_request` FOREIGN KEY (`request_id`) REFERENCES `mentorships` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notifications_sender` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `saved_trainers`
--
ALTER TABLE `saved_trainers`
  ADD CONSTRAINT `saved_trainers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_trainers_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_skills`
--
ALTER TABLE `user_skills`
  ADD CONSTRAINT `user_skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_skills_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

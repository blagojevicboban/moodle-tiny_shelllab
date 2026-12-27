@editor @editor_tiny @tiny @tiny_shelllab
Feature: Insert a ShellLab exercise from the TinyMCE editor
  As a teacher
  In order to embed Linux and Git exercises in course content
  I need the ShellLab button in the TinyMCE editor

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |

  @javascript
  Scenario: Teacher sees the ShellLab toolbar button in TinyMCE
    When I am on the "C1" "Course" page logged in as teacher
    And I turn editing mode on
    And I add a "page" activity to course "Course 1" section "1"
    Then "button[aria-label='Insert a ShellLab exercise']" "css_element" should exist
